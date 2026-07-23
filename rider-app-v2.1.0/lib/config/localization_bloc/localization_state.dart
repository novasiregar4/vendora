import 'dart:ui';

import 'package:equatable/equatable.dart';

import '../indonesia_localization.dart';

class LocalizationState extends Equatable {
  final Locale locale;

  const LocalizationState({this.locale = IndonesiaLocalization.locale});

  LocalizationState copyWith({Locale? locale}) {
    return LocalizationState(locale: locale ?? this.locale);
  }

  String get languageCode => locale.languageCode;

  bool get isRTL => const ['ar'].contains(languageCode);

  @override
  List<Object?> get props => [locale];
}
