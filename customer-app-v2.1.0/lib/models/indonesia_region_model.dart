import 'package:equatable/equatable.dart';

/// Generic Administrative Region Model (Province, City, District, Village)
class IndonesiaRegionModel extends Equatable {
  final String id;
  final String name;
  final String? code;
  final String? parentId;

  const IndonesiaRegionModel({
    required this.id,
    required this.name,
    this.code,
    this.parentId,
  });

  factory IndonesiaRegionModel.fromJson(Map<String, dynamic>? json) {
    if (json == null) {
      return const IndonesiaRegionModel(id: '', name: '');
    }
    return IndonesiaRegionModel(
      id: json['id']?.toString() ?? '',
      name: json['name']?.toString() ?? '',
      code: json['code']?.toString(),
      parentId: json['parent_id']?.toString() ?? json['province_id']?.toString() ?? json['city_id']?.toString() ?? json['district_id']?.toString(),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'id': id,
      'name': name,
      if (code != null) 'code': code,
      if (parentId != null) 'parent_id': parentId,
    };
  }

  @override
  List<Object?> get props => [id, name, code, parentId];
}

/// Model for Province (Provinsi)
class ProvinceModel extends IndonesiaRegionModel {
  const ProvinceModel({
    required super.id,
    required super.name,
    super.code,
  });

  factory ProvinceModel.fromJson(Map<String, dynamic>? json) {
    if (json == null) {
      return const ProvinceModel(id: '', name: '');
    }
    return ProvinceModel(
      id: json['id']?.toString() ?? json['province_id']?.toString() ?? '',
      name: json['name']?.toString() ?? json['province_name']?.toString() ?? '',
      code: json['code']?.toString(),
    );
  }
}

/// Model for Regency/City (Kota/Kabupaten)
class RegencyModel extends IndonesiaRegionModel {
  final String provinceId;

  const RegencyModel({
    required super.id,
    required super.name,
    required this.provinceId,
    super.code,
  }) : super(parentId: provinceId);

  factory RegencyModel.fromJson(Map<String, dynamic>? json) {
    if (json == null) {
      return const RegencyModel(id: '', name: '', provinceId: '');
    }
    return RegencyModel(
      id: json['id']?.toString() ?? json['city_id']?.toString() ?? json['regency_id']?.toString() ?? '',
      name: json['name']?.toString() ?? json['city_name']?.toString() ?? '',
      provinceId: json['province_id']?.toString() ?? json['parent_id']?.toString() ?? '',
      code: json['code']?.toString(),
    );
  }

  @override
  Map<String, dynamic> toJson() {
    final data = super.toJson();
    data['province_id'] = provinceId;
    return data;
  }

  @override
  List<Object?> get props => [...super.props, provinceId];
}

/// Model for District (Kecamatan)
class DistrictModel extends IndonesiaRegionModel {
  final String regencyId;

  const DistrictModel({
    required super.id,
    required super.name,
    required this.regencyId,
    super.code,
  }) : super(parentId: regencyId);

  factory DistrictModel.fromJson(Map<String, dynamic>? json) {
    if (json == null) {
      return const DistrictModel(id: '', name: '', regencyId: '');
    }
    return DistrictModel(
      id: json['id']?.toString() ?? json['district_id']?.toString() ?? '',
      name: json['name']?.toString() ?? json['district_name']?.toString() ?? '',
      regencyId: json['city_id']?.toString() ?? json['regency_id']?.toString() ?? json['parent_id']?.toString() ?? '',
      code: json['code']?.toString(),
    );
  }

  @override
  Map<String, dynamic> toJson() {
    final data = super.toJson();
    data['regency_id'] = regencyId;
    return data;
  }

  @override
  List<Object?> get props => [...super.props, regencyId];
}

/// Model for Village (Kelurahan / Desa)
class VillageModel extends IndonesiaRegionModel {
  final String districtId;
  final String? postalCode;

  const VillageModel({
    required super.id,
    required super.name,
    required this.districtId,
    this.postalCode,
    super.code,
  }) : super(parentId: districtId);

  factory VillageModel.fromJson(Map<String, dynamic>? json) {
    if (json == null) {
      return const VillageModel(id: '', name: '', districtId: '');
    }
    return VillageModel(
      id: json['id']?.toString() ?? json['village_id']?.toString() ?? '',
      name: json['name']?.toString() ?? json['village_name']?.toString() ?? '',
      districtId: json['district_id']?.toString() ?? json['parent_id']?.toString() ?? '',
      postalCode: json['postal_code']?.toString() ?? json['post_code']?.toString(),
      code: json['code']?.toString(),
    );
  }

  @override
  Map<String, dynamic> toJson() {
    final data = super.toJson();
    data['district_id'] = districtId;
    if (postalCode != null) data['postal_code'] = postalCode;
    return data;
  }

  @override
  List<Object?> get props => [...super.props, districtId, postalCode];
}

/// Complete Indonesian Administrative Address Model
class IndonesiaAddressData extends Equatable {
  final ProvinceModel? province;
  final RegencyModel? regency;
  final DistrictModel? district;
  final VillageModel? village;
  final String? streetAddress;
  final String? postalCode;

  const IndonesiaAddressData({
    this.province,
    this.regency,
    this.district,
    this.village,
    this.streetAddress,
    this.postalCode,
  });

  factory IndonesiaAddressData.fromJson(Map<String, dynamic>? json) {
    if (json == null) {
      return const IndonesiaAddressData();
    }
    return IndonesiaAddressData(
      province: json['province'] != null ? ProvinceModel.fromJson(json['province'] as Map<String, dynamic>?) : null,
      regency: json['regency'] != null || json['city'] != null
          ? RegencyModel.fromJson((json['regency'] ?? json['city']) as Map<String, dynamic>?)
          : null,
      district: json['district'] != null ? DistrictModel.fromJson(json['district'] as Map<String, dynamic>?) : null,
      village: json['village'] != null ? VillageModel.fromJson(json['village'] as Map<String, dynamic>?) : null,
      streetAddress: json['street_address']?.toString() ?? json['address_detail']?.toString(),
      postalCode: json['postal_code']?.toString(),
    );
  }

  Map<String, dynamic> toJson() {
    return {
      'province': province?.toJson(),
      'regency': regency?.toJson(),
      'district': district?.toJson(),
      'village': village?.toJson(),
      'street_address': streetAddress,
      'postal_code': postalCode,
    };
  }

  @override
  List<Object?> get props => [province, regency, district, village, streetAddress, postalCode];
}
