import 'package:hyper_local_seller/bloc/pagination/paginated_state.dart';
import 'package:hyper_local_seller/bloc/pagination/pagination_guard.dart';
import 'package:hyper_local_seller/bloc/pagination/pagination_response.dart';
import 'package:hyper_local_seller/service/connectivity_service.dart';

typedef StateEmitter<T> = void Function(PaginatedState<T> state);

class PaginationController<T> {
  final Future<PaginationResponse<T>> Function(int page, int perPage) fetcher;
  final StateEmitter<T> emit;
  final int perPage;

  PaginationController({
    required this.fetcher,
    required this.emit,
    this.perPage = 30,
  });

  /// Reset pagination state
  void reset() {
    emit(PaginatedState<T>());
  }

  /// Initial load
  Future<void> loadInitial({
    bool silent = false,
    PaginatedState<T>? currentState,
  }) async {
    final state = currentState ?? PaginatedState<T>();

    if (!silent) {
      emit(state.copyWith(
        isInitialLoading: true,
        items: [],
        clearOperation: true,
      ));
    }

    await _fetchData(
      page: 1,
      currentState: state,
      onStart: (s) {
        emit(s.copyWith(
          isInitialLoading: !silent && s.items.isEmpty,
          isRefreshing: silent,
        ));
      },
    );
  }

  /// Refresh existing data
  Future<void> refresh(PaginatedState<T> currentState) async {
    if (currentState.isInitialLoading || currentState.isRefreshing) {
      return;
    }

    emit(currentState.copyWith(isRefreshing: true));

    await _fetchData(
      page: 1,
      currentState: currentState,
      onStart: (s) {
        emit(s.copyWith(isRefreshing: true));
      },
    );
  }

  /// Load next page
  Future<void> loadNextPage(PaginatedState<T> currentState) async {
    if (!currentState.hasMore ||
        currentState.isInitialLoading ||
        currentState.isRefreshing ||
        currentState.isPaginating) {
      return;
    }

    if (!await ConnectivityService.isConnected()) {
      return;
    }

    emit(currentState.copyWith(isPaginating: true));

    await _fetchData(
      page: currentState.currentPage + 1,
      currentState: currentState,
      isNextPage: true,
      onStart: (s) {
        emit(s.copyWith(isPaginating: true));
      },
    );
  }

  Future<void> _fetchData({
    required int page,
    required PaginatedState<T> currentState,
    required void Function(PaginatedState<T>) onStart,
    bool isNextPage = false,
  }) async {
    onStart(currentState);

    try {
      final response = await fetcher(page, perPage);

      final List<T> items = isNextPage
          ? [...currentState.items, ...response.items]
          : response.items;

      final shouldStop = PaginationGuard.shouldStopPagination(
        itemsReceived: response.items,
        currentItems: isNextPage ? currentState.items : [],
        total: response.total,
        hasMoreBackend: response.hasMore,
        perPage: perPage,
      );

      emit(
        currentState.copyWith(
          items: items,
          currentPage: page,
          total: response.total ?? currentState.total,
          hasMore: !shouldStop,
          isInitialLoading: false,
          isRefreshing: false,
          isPaginating: false,
          error: null,
        ),
      );
    } catch (e) {
      emit(
        currentState.copyWith(
          isInitialLoading: false,
          isRefreshing: false,
          isPaginating: false,
          error: e.toString(),
        ),
      );
    }
  }
}