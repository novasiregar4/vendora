@php
    use App\Models\Setting;

    $isEdit = isset($category) && $category;
    $action = $isEdit ? route('admin.categories.update', $category->id) : route('admin.categories.store');
    $pageTitle = $isEdit ? 'Edit Category' : __('labels.create_category');
    $submitLabel = $isEdit ? 'Update Category' : __('labels.create_new_category');
    $selectedParent = old('parent_id', $category->parent_id ?? null);
    $backgroundType = old('background_type', $category?->background_type?->value ?? $category?->background_type ?? '');
    $backgroundColor = old('background_color', $category->background_color ?? '');
    $fontColor = old('font_color', $category->font_color ?? '');
    $commission = old('commission', $category->commission ?? 0);
    $statusValue = old('status', $category->status ?? \App\Enums\CategoryStatusEnum::ACTIVE());
    $requiresApproval = old('requires_approval', $category->requires_approval ?? true);
    $searchLabels = old('searchLabels', $category->searchLabelSetting?->search_labels ?? []);
@endphp

<form class="form-submit" action="{{ $action }}" method="POST" enctype="multipart/form-data"
      data-redirect="{{ route('admin.categories.index') }}">
    @csrf
    <input type="hidden" name="id" id="category-id" value="{{ $category->id ?? '' }}">

    <div class="card">
        <div class="card-header">
            <div>
                <h3 class="card-title">{{ $pageTitle }}</h3>
                <p class="text-secondary mb-0">{{ __('labels.categories') }}</p>
            </div>
        </div>
        <div class="card-body">
            <div class="mb-4">
                <h4 class="mb-2">{{ __('labels.basic_information') }}</h4>
                <div class="border-top"></div>
            </div>

            <div class="mb-3">
                <label class="form-label required">{{ __('labels.category_name') }}</label>
                <input type="text" class="form-control" name="title"
                       value="{{ old('title', $category->title ?? '') }}"
                       placeholder="{{ __('labels.enter_category_name') }}">
                @error('title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('labels.description') }}</label>
                <textarea class="form-control" name="description" rows="3"
                          placeholder="{{ __('labels.enter_description') }}">{{ old('description', $category->description ?? '') }}</textarea>
                @error('description')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">
                    {{ __('labels.parent_category') }}
                    <x-form-info-tooltip :title="__('messages.category_parent_info_message')" />
                </label>
                <select type="text" class="form-select" id="select-parent-category" name="parent_id">
                    @if($isEdit && $category->parent)
                        <option value="{{ $category->parent->id }}" selected>{{ $category->parent->title }}</option>
                    @elseif($selectedParent)
                        <option value="{{ $selectedParent }}" selected>{{ $selectedParent }}</option>
                    @endif
                </select>
                @error('parent_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('labels.search_labels') }}</label>
                <select class="form-select" id="category-search-labels" name="searchLabels[]" multiple>
                    @foreach($searchLabels as $label)
                        <option value="{{ $label }}" selected>{{ $label }}</option>
                    @endforeach
                </select>
                <small class="form-hint">{{ __('labels.category_search_labels_help') }}</small>
                @error('searchLabels')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                @error('searchLabels.*')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4 mb-4">
                <h4 class="mb-2">{{ __('labels.media') }}</h4>
                <div class="border-top"></div>
            </div>

            <div class="mb-4">
                <div class="row g-3">
                    <div class="col-md-6 col-xl-4">
                        <label class="form-label required">{{ __('labels.image') }}</label>
                        <input type="file" class="form-control" id="image-upload" name="image" data-image-url=""/>
                        @error('image')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @if($isEdit && !empty($category->image))
                            <div class="border rounded p-2 mt-2 text-center bg-white">
                                <img src="{{ $category->image }}" alt="{{ $category->title }}" class="img-fluid rounded" style="max-height: 96px;">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <label class="form-label">
                            {{ __('labels.icon') }}
                            <x-form-info-tooltip :title="__('messages.category_icon_info_message')" />
                        </label>
                        <input type="file" class="form-control" id="icon-upload" name="icon" data-image-url=""/>
                        @error('icon')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @if($isEdit && !empty($category->icon))
                            <div class="border rounded p-2 mt-2 text-center bg-white">
                                <img src="{{ $category->icon }}" alt="{{ $category->title }}" class="img-fluid rounded" style="max-height: 96px;">
                            </div>
                        @endif
                    </div>

                    <div class="col-md-6 col-xl-4">
                        <label class="form-label">
                            {{ __('labels.active_icon') }}
                            <x-form-info-tooltip :title="__('messages.category_active_icon_info_message')" />
                        </label>
                        <input type="file" class="form-control" id="active-icon-upload" name="active_icon" data-image-url=""/>
                        @error('active_icon')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        @if($isEdit && !empty($category->active_icon))
                            <div class="border rounded p-2 mt-2 text-center bg-white">
                                <img src="{{ $category->active_icon }}" alt="{{ $category->title }}" class="img-fluid rounded" style="max-height: 96px;">
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-4 mb-4">
                <h4 class="mb-2">Appearance</h4>
                <div class="border-top"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    {{ __('labels.background_type') }}
                    <x-form-info-tooltip :title="__('messages.category_background_type_info_message')" />
                </label>
                <select class="form-select" name="background_type" id="background-type-select">
                    <option value="">{{ __('labels.select_background_type') }}</option>
                    <option value="color" {{ $backgroundType === 'color' ? 'selected' : '' }}>{{ __('labels.color') }}</option>
                    <option value="image" {{ $backgroundType === 'image' ? 'selected' : '' }}>{{ __('labels.image') }}</option>
                </select>
                <small class="form-text text-muted">{{ __('labels.background_home_page_note') }}</small>
                @error('background_type')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3" id="background-color-field" style="{{ $backgroundType === 'color' ? '' : 'display: none;' }}">
                <label class="form-label required">{{ __('labels.background_color') }}</label>
                <input type="color" class="form-control form-control-color w-100"
                       name="background_color" id="background-color-input" value="{{ $backgroundColor }}"/>
                @error('background_color')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3" id="background-image-field" style="{{ $backgroundType === 'image' ? '' : 'display: none;' }}">
                <label class="form-label required">{{ __('labels.background_image') }}</label>
                <input type="file" class="form-control" id="background-image-upload" name="background_image" data-image-url=""/>
                @error('background_image')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                @if($isEdit && !empty($category->background_image))
                    <div class="border rounded p-2 mt-2">
                        <img src="{{ $category->background_image }}" alt="{{ $category->title }}" class="img-fluid rounded" style="max-height: 140px;">
                    </div>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">{{ __('labels.font_color') }}</label>
                <input type="color" class="form-control form-control-color w-100" name="font_color"
                       id="font-color-input" value="{{ $fontColor ?: '#000000' }}"/>
                @error('font_color')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-4 mb-4">
                <h4 class="mb-2">{{ __('labels.settings') }}</h4>
                <div class="border-top"></div>
            </div>

            <div class="mb-3">
                <label class="form-label">
                    {{ __('labels.commission') }}
                    <x-form-info-tooltip :title="__('messages.category_commission_info_message')" />
                </label>
                @if(Setting::isSubscriptionEnabled() && Setting::isSystemVendorTypeMultiple())
                    <div class="alert alert-info alert-dismissible" role="alert">
                        <div class="alert-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                 stroke-linecap="round" stroke-linejoin="round"
                                 class="icon alert-icon icon-2">
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                <path d="M12 9h.01"></path>
                                <path d="M11 12h1v4h1"></path>
                            </svg>
                        </div>
                        {{ __('labels.subscription_commission_note') }}
                    </div>
                @endif
                <input type="number" class="form-control" name="commission" id="commission"
                       placeholder="{{ __('labels.commission_placeholder') }}" step="0.01" min="0"
                       max="100" value="{{ $commission }}"/>
                <small class="form-text text-muted">Enter commission percentage (0-100)</small>
                @error('commission')
                <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3 form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="status" id="status-switch"
                               value="active" {{ $statusValue === 'active' ? 'checked' : '' }}>
                        <label class="form-check-label" for="status-switch">{{ __('labels.status') }}</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3 form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="requires_approval"
                               id="approval-switch" value="1" {{ $requiresApproval ? 'checked' : '' }}>
                        <label class="form-check-label" for="approval-switch">
                            {{ __('labels.requires_approval') }}
                            <x-form-info-tooltip :title="__('messages.category_requires_approval_info_message')" />
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-4 mb-4">
                <h4 class="mb-2">{{ __('labels.seo_settings') }}</h4>
                <div class="border-top"></div>
            </div>

            <x-seo-fields :metadata="$category?->metadata" />
        </div>
        <div class="card-footer d-flex justify-content-end align-items-center flex-wrap gap-2">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">
                {{ __('labels.cancel') }}
            </a>
            <button type="submit" class="btn btn-primary">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="icon icon-2"
                >
                    <path d="M12 5l0 14"/>
                    <path d="M5 12l14 0"/>
                </svg>
                {{ $submitLabel }}
            </button>
        </div>
    </div>
</form>
