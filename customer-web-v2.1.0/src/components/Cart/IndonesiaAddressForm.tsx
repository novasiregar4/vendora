import React, { FC, useEffect, useState, useMemo } from "react";

export interface RegionItem {
  id: string | number;
  name: string;
}

export interface IndonesiaAddressValue {
  province: RegionItem | null;
  city: RegionItem | null;
  district: RegionItem | null;
  village: RegionItem | null;
  detailAddress?: string;
  postalCode?: string;
}

export interface IndonesiaAddressFormProps {
  value?: Partial<IndonesiaAddressValue>;
  onChange?: (val: IndonesiaAddressValue) => void;
  className?: string;
  disabled?: boolean;
}

/**
 * Sanitasi string input untuk mencegah Cross-Site Scripting (XSS)
 */
const sanitizeInput = (str: string): string => {
  if (typeof str !== "string") return "";
  return str
    .replace(/&/g, "&amp;")
    .replace(/</g, "&lt;")
    .replace(/>/g, "&gt;")
    .replace(/"/g, "&quot;")
    .replace(/'/g, "&#x27;")
    .replace(/\//g, "&#x2F;");
};

/**
 * Sanitasi objek RegionItem
 */
const sanitizeRegion = (item: RegionItem | null): RegionItem | null => {
  if (!item) return null;
  return {
    id: String(item.id).replace(/[^\w-]/g, ""), // Hanya mengizinkan alfanumerik dan tanda hubung
    name: sanitizeInput(item.name),
  };
};

const IndonesiaAddressForm: FC<IndonesiaAddressFormProps> = ({
  value,
  onChange,
  className = "",
  disabled = false,
}: IndonesiaAddressFormProps) => {
  const [provinces, setProvinces] = useState<RegionItem[]>([]);
  const [cities, setCities] = useState<RegionItem[]>([]);
  const [districts, setDistricts] = useState<RegionItem[]>([]);
  const [villages, setVillages] = useState<RegionItem[]>([]);

  const [selectedProvince, setSelectedProvince] = useState<RegionItem | null>(value?.province || null);
  const [selectedCity, setSelectedCity] = useState<RegionItem | null>(value?.city || null);
  const [selectedDistrict, setSelectedDistrict] = useState<RegionItem | null>(value?.district || null);
  const [selectedVillage, setSelectedVillage] = useState<RegionItem | null>(value?.village || null);
  const [detailAddress, setDetailAddress] = useState<string>(value?.detailAddress || "");
  const [postalCode, setPostalCode] = useState<string>(value?.postalCode || "");

  const [loadingProvince, setLoadingProvince] = useState<boolean>(false);
  const [loadingCity, setLoadingCity] = useState<boolean>(false);
  const [loadingDistrict, setLoadingDistrict] = useState<boolean>(false);
  const [loadingVillage, setLoadingVillage] = useState<boolean>(false);

  useEffect(() => {
    const fetchProvinces = async () => {
      setLoadingProvince(true);
      try {
        const res = await fetch("/api/regions/provinces");
        if (res.ok) {
          const raw = await res.json();
          const list: RegionItem[] = Array.isArray(raw?.data) ? raw.data : Array.isArray(raw) ? raw : [];
          setProvinces(list.map((p) => sanitizeRegion(p)!));
        }
      } catch (err) {
        console.error("Failed to load provinces safely", err);
      } finally {
        setLoadingProvince(false);
      }
    };
    fetchProvinces();
  }, []);

  useEffect(() => {
    if (!selectedProvince?.id) {
      setCities([]);
      return;
    }
    const fetchCities = async () => {
      setLoadingCity(true);
      try {
        const res = await fetch(`/api/regions/cities?province_id=${encodeURIComponent(selectedProvince.id)}`);
        if (res.ok) {
          const raw = await res.json();
          const list: RegionItem[] = Array.isArray(raw?.data) ? raw.data : Array.isArray(raw) ? raw : [];
          setCities(list.map((c) => sanitizeRegion(c)!));
        }
      } catch (err) {
        console.error("Failed to load cities safely", err);
      } finally {
        setLoadingCity(false);
      }
    };
    fetchCities();
  }, [selectedProvince?.id]);

  useEffect(() => {
    if (!selectedCity?.id) {
      setDistricts([]);
      return;
    }
    const fetchDistricts = async () => {
      setLoadingDistrict(true);
      try {
        const res = await fetch(`/api/regions/districts?city_id=${encodeURIComponent(selectedCity.id)}`);
        if (res.ok) {
          const raw = await res.json();
          const list: RegionItem[] = Array.isArray(raw?.data) ? raw.data : Array.isArray(raw) ? raw : [];
          setDistricts(list.map((d) => sanitizeRegion(d)!));
        }
      } catch (err) {
        console.error("Failed to load districts safely", err);
      } finally {
        setLoadingDistrict(false);
      }
    };
    fetchDistricts();
  }, [selectedCity?.id]);

  useEffect(() => {
    if (!selectedDistrict?.id) {
      setVillages([]);
      return;
    }
    const fetchVillages = async () => {
      setLoadingVillage(true);
      try {
        const res = await fetch(`/api/regions/villages?district_id=${encodeURIComponent(selectedDistrict.id)}`);
        if (res.ok) {
          const raw = await res.json();
          const list: RegionItem[] = Array.isArray(raw?.data) ? raw.data : Array.isArray(raw) ? raw : [];
          setVillages(list.map((v) => sanitizeRegion(v)!));
        }
      } catch (err) {
        console.error("Failed to load villages safely", err);
      } finally {
        setLoadingVillage(false);
      }
    };
    fetchVillages();
  }, [selectedDistrict?.id]);

  const emitChange = (updated: Partial<IndonesiaAddressValue>) => {
    if (onChange) {
      onChange({
        province: selectedProvince,
        city: selectedCity,
        district: selectedDistrict,
        village: selectedVillage,
        detailAddress: sanitizeInput(detailAddress),
        postalCode: sanitizeInput(postalCode).replace(/\D/g, "").slice(0, 5),
        ...updated,
      });
    }
  };

  return (
    <div className={`space-y-4 ${className}`}>
      <h3 className="text-sm font-semibold text-gray-800 dark:text-gray-200 uppercase tracking-wider">
        Alamat Administrative Indonesia
      </h3>

      <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
        {/* Provinsi */}
        <div className="flex flex-col space-y-1">
          <label className="text-xs font-medium text-gray-600 dark:text-gray-400">
            Provinsi {loadingProvince && <span className="text-blue-500">(Memuat...)</span>}
          </label>
          <select
            value={selectedProvince?.id || ""}
            onChange={(e: React.ChangeEvent<HTMLSelectElement>) => {
              const found = provinces.find((p: RegionItem) => String(p.id) === String(e.target.value)) || null;
              setSelectedProvince(found);
              setSelectedCity(null);
              setSelectedDistrict(null);
              setSelectedVillage(null);
              emitChange({ province: found, city: null, district: null, village: null });
            }}
            disabled={disabled || loadingProvince}
            className="w-full px-3 py-2 text-sm bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
          >
            <option value="">-- Pilih Provinsi --</option>
            {provinces.map((prov: RegionItem) => (
              <option key={prov.id} value={prov.id}>
                {prov.name}
              </option>
            ))}
          </select>
        </div>

        {/* Kota / Kabupaten */}
        <div className="flex flex-col space-y-1">
          <label className="text-xs font-medium text-gray-600 dark:text-gray-400">
            Kota / Kabupaten {loadingCity && <span className="text-blue-500">(Memuat...)</span>}
          </label>
          <select
            value={selectedCity?.id || ""}
            onChange={(e: React.ChangeEvent<HTMLSelectElement>) => {
              const found = cities.find((c: RegionItem) => String(c.id) === String(e.target.value)) || null;
              setSelectedCity(found);
              setSelectedDistrict(null);
              setSelectedVillage(null);
              emitChange({ city: found, district: null, village: null });
            }}
            disabled={disabled || !selectedProvince || loadingCity}
            className="w-full px-3 py-2 text-sm bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
          >
            <option value="">-- Pilih Kota / Kabupaten --</option>
            {cities.map((city: RegionItem) => (
              <option key={city.id} value={city.id}>
                {city.name}
              </option>
            ))}
          </select>
        </div>

        {/* Kecamatan */}
        <div className="flex flex-col space-y-1">
          <label className="text-xs font-medium text-gray-600 dark:text-gray-400">
            Kecamatan {loadingDistrict && <span className="text-blue-500">(Memuat...)</span>}
          </label>
          <select
            value={selectedDistrict?.id || ""}
            onChange={(e: React.ChangeEvent<HTMLSelectElement>) => {
              const found = districts.find((d: RegionItem) => String(d.id) === String(e.target.value)) || null;
              setSelectedDistrict(found);
              setSelectedVillage(null);
              emitChange({ district: found, village: null });
            }}
            disabled={disabled || !selectedCity || loadingDistrict}
            className="w-full px-3 py-2 text-sm bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
          >
            <option value="">-- Pilih Kecamatan --</option>
            {districts.map((dist: RegionItem) => (
              <option key={dist.id} value={dist.id}>
                {dist.name}
              </option>
            ))}
          </select>
        </div>

        {/* Kelurahan / Desa */}
        <div className="flex flex-col space-y-1">
          <label className="text-xs font-medium text-gray-600 dark:text-gray-400">
            Kelurahan / Desa {loadingVillage && <span className="text-blue-500">(Memuat...)</span>}
          </label>
          <select
            value={selectedVillage?.id || ""}
            onChange={(e: React.ChangeEvent<HTMLSelectElement>) => {
              const found = villages.find((v: RegionItem) => String(v.id) === String(e.target.value)) || null;
              setSelectedVillage(found);
              emitChange({ village: found });
            }}
            disabled={disabled || !selectedDistrict || loadingVillage}
            className="w-full px-3 py-2 text-sm bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
          >
            <option value="">-- Pilih Kelurahan / Desa --</option>
            {villages.map((vil: RegionItem) => (
              <option key={vil.id} value={vil.id}>
                {vil.name}
              </option>
            ))}
          </select>
        </div>
      </div>

      {/* Kode Pos & Detail Alamat */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-4 pt-2">
        <div className="md:col-span-1 flex flex-col space-y-1">
          <label className="text-xs font-medium text-gray-600 dark:text-gray-400">Kode Pos</label>
          <input
            type="text"
            maxLength={5}
            placeholder="12340"
            value={postalCode}
            disabled={disabled}
            onChange={(e: React.ChangeEvent<HTMLInputElement>) => {
              const cleaned = e.target.value.replace(/\D/g, "").slice(0, 5);
              setPostalCode(cleaned);
              emitChange({ postalCode: cleaned });
            }}
            className="w-full px-3 py-2 text-sm bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
          />
        </div>

        <div className="md:col-span-3 flex flex-col space-y-1">
          <label className="text-xs font-medium text-gray-600 dark:text-gray-400">Alamat Lengkap / Jalan</label>
          <input
            type="text"
            maxLength={255}
            placeholder="Jl. Sudirman No. 12, RT 01/RW 02"
            value={detailAddress}
            disabled={disabled}
            onChange={(e: React.ChangeEvent<HTMLInputElement>) => {
              const cleaned = e.target.value;
              setDetailAddress(cleaned);
              emitChange({ detailAddress: sanitizeInput(cleaned) });
            }}
            className="w-full px-3 py-2 text-sm bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-700 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
          />
        </div>
      </div>
    </div>
  );
};

export default IndonesiaAddressForm;
