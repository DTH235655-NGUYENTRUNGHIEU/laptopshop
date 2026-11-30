<?php

namespace App\Imports;

use App\Models\HangSanXuat;
use App\Models\LoaiSanPham;
use App\Models\SanPham;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SanPhamImport implements ToCollection, WithHeadingRow
{
    public int $soDongThanhCong = 0;
    public array $danhSachLoi = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $dongExcel = $index + 2; // Dòng 1 là tiêu đề cột
            $data = $row->toArray();

            // Bỏ qua dòng hoàn toàn trống
            if (empty(array_filter($data, fn ($v) => $v !== null && trim((string) $v) !== ''))) {
                continue;
            }

            // Hỗ trợ cả tiêu đề tên cột CSDL và tiêu đề tiếng Việt có dấu
            $tenSanPham = trim((string) ($data['tensanpham'] ?? $data['ten_san_pham'] ?? $data['ten_laptop'] ?? ''));
            $maSanPhamRaw = trim((string) ($data['masanpham'] ?? $data['ma_san_pham'] ?? $data['sku'] ?? ''));
            $loaiInput = trim((string) ($data['loaisanpham_id'] ?? $data['ma_loai'] ?? $data['loai_san_pham'] ?? ''));
            $hangInput = trim((string) ($data['hangsanxuat_id'] ?? $data['ma_hang'] ?? $data['ma_hang_san_xuat'] ?? $data['hang_san_xuat'] ?? ''));

            if ($tenSanPham === '') {
                $this->danhSachLoi[] = "Dòng {$dongExcel}: Thiếu tên sản phẩm (cột tensanpham).";
                continue;
            }

            // Tìm ID Loại sản phẩm (chấp nhận cả ID số lẫn tên/slug loại)
            $loaiId = $this->timLoaiSanPhamId($loaiInput);
            if (!$loaiId) {
                $this->danhSachLoi[] = "Dòng {$dongExcel} ({$tenSanPham}): Không tìm thấy loại sản phẩm '{$loaiInput}' (cột loaisanpham_id).";
                continue;
            }

            // Tìm ID Hãng sản xuất (chấp nhận cả ID số lẫn tên/slug hãng)
            $hangId = $this->timHangSanXuatId($hangInput);
            if (!$hangId) {
                $this->danhSachLoi[] = "Dòng {$dongExcel} ({$tenSanPham}): Không tìm thấy hãng sản xuất '{$hangInput}' (cột hangsanxuat_id).";
                continue;
            }

            $maSanPham = $maSanPhamRaw !== ''
                ? strtoupper($maSanPhamRaw)
                : 'SP-' . strtoupper(Str::random(6));

            // Đảm bảo tensanpham_slug không đụng ràng buộc UNIQUE trong MySQL
            $baseSlug = !empty($data['tensanpham_slug'])
                ? Str::slug((string) $data['tensanpham_slug'], '-')
                : Str::slug($tenSanPham, '-');
            $slug = $baseSlug;
            $demSlug = 1;

            while (SanPham::where('tensanpham_slug', $slug)->where('masanpham', '!=', $maSanPham)->exists()) {
                $slug = $baseSlug . '-' . $demSlug++;
            }

            $soLuong = max(0, (int) preg_replace('/\D+/', '', (string) ($data['soluong'] ?? $data['so_luong'] ?? 0)));
            $donGia = max(0, (int) preg_replace('/\D+/', '', (string) ($data['dongia'] ?? $data['don_gia'] ?? 0)));

            $giaKmRaw = preg_replace('/\D+/', '', (string) ($data['giakhuyenmai'] ?? $data['gia_khuyen_mai'] ?? ''));
            $giaKhuyenMai = ($giaKmRaw !== '' && (int) $giaKmRaw > 0 && (int) $giaKmRaw < $donGia)
                ? (int) $giaKmRaw
                : null;

            $baoHanh = (int) preg_replace('/\D+/', '', (string) ($data['baohanh'] ?? $data['bao_hanh'] ?? 12));
            if ($baoHanh <= 0) {
                $baoHanh = 12;
            }

            $trongLuongRaw = str_replace(',', '.', trim((string) ($data['trongluong'] ?? $data['trong_luong'] ?? '')));
            $trongLuong = is_numeric($trongLuongRaw) ? (float) $trongLuongRaw : null;

            SanPham::updateOrCreate(
                ['masanpham' => $maSanPham],
                [
                    'loaisanpham_id' => $loaiId,
                    'hangsanxuat_id' => $hangId,
                    'tensanpham' => $tenSanPham,
                    'tensanpham_slug' => $slug,
                    'soluong' => $soLuong,
                    'dongia' => $donGia,
                    'giakhuyenmai' => $giaKhuyenMai,
                    'hinhanh' => !empty($data['hinhanh']) ? trim((string) $data['hinhanh']) : null,
                    'cpu' => trim((string) ($data['cpu'] ?? '')) ?: 'Đang cập nhật',
                    'ram' => trim((string) ($data['ram'] ?? '')) ?: 'Đang cập nhật',
                    'ocung' => trim((string) ($data['ocung'] ?? $data['o_cung'] ?? '')) ?: 'Đang cập nhật',
                    'carddohoa' => trim((string) ($data['carddohoa'] ?? $data['card_do_hoa'] ?? '')) ?: 'Đang cập nhật',
                    'manhinh' => trim((string) ($data['manhinh'] ?? $data['man_hinh'] ?? '')) ?: 'Đang cập nhật',
                    'hedieuhanh' => trim((string) ($data['hedieuhanh'] ?? $data['he_dieu_hanh'] ?? '')) ?: 'Windows 11 Home',
                    'pin' => trim((string) ($data['pin'] ?? '')) ?: null,
                    'trongluong' => $trongLuong,
                    'mausac' => trim((string) ($data['mausac'] ?? $data['mau_sac'] ?? '')) ?: null,
                    'baohanh' => $baoHanh,
                    'motasanpham' => $data['motasanpham'] ?? $data['mo_ta'] ?? null,
                    'noibat' => isset($data['noibat']) ? (int) (bool) $data['noibat'] : 0,
                    'trangthai' => isset($data['trangthai']) ? (int) (bool) $data['trangthai'] : 1,
                ]
            );

            $this->soDongThanhCong++;
        }
    }

    private function timLoaiSanPhamId(string $giaTri): ?int
    {
        if ($giaTri === '') {
            return null;
        }

        if (ctype_digit($giaTri)) {
            return LoaiSanPham::where('id', (int) $giaTri)->value('id');
        }

        $slug = Str::slug($giaTri, '-');

        return LoaiSanPham::where('tenloai', $giaTri)
            ->orWhere('tenloai_slug', $slug)
            ->value('id');
    }

    private function timHangSanXuatId(string $giaTri): ?int
    {
        if ($giaTri === '') {
            return null;
        }

        if (ctype_digit($giaTri)) {
            return HangSanXuat::where('id', (int) $giaTri)->value('id');
        }

        $slug = Str::slug($giaTri, '-');

        return HangSanXuat::where('tenhang', $giaTri)
            ->orWhere('tenhang_slug', $slug)
            ->value('id');
    }
}