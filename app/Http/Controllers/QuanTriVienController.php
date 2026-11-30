<?php

namespace App\Http\Controllers;

use App\Models\DonHang;
use App\Models\HoaDon;
use App\Models\LienHe;
use App\Models\SanPham;
use App\Models\User;

class QuanTriVienController extends Controller
{
    public function getHome()
    {
        $tongDoanhThu = HoaDon::where('trangthai', 'da_thanh_toan')->sum('tongthanhtoan');
        $doanhThuOnline = HoaDon::where('trangthai', 'da_thanh_toan')->whereNotNull('donhang_id')->sum('tongthanhtoan');
        $doanhThuTaiQuay = HoaDon::where('trangthai', 'da_thanh_toan')->whereNull('donhang_id')->sum('tongthanhtoan');

        // Tổng đơn bán hàng = Đơn đặt Online + Hóa đơn bán trực tiếp tại quầy
        $donOnlineCount = DonHang::count();
        $donTaiQuayCount = HoaDon::whereNull('donhang_id')->count();
        $tongDonHang = $donOnlineCount + $donTaiQuayCount;
        $donHangChoDuyet = DonHang::where('tinhtrang_id', 1)->count();

        $tongSanPham = SanPham::count();
        $tongKhachHang = User::where('role', 'user')->count();
        $lienHeChuaXuLy = LienHe::where('trangthai', 'chua_xuly')->count();

        // Doanh thu 12 tháng trong năm hiện tại (từ Hóa đơn đã thanh toán: Online + Tại quầy)
        $namHienTai = (int) date('Y');
        $duLieuThang = HoaDon::selectRaw('MONTH(ngaylaphoadon) as thang, SUM(tongthanhtoan) as doanhthu')
            ->whereYear('ngaylaphoadon', $namHienTai)
            ->where('trangthai', 'da_thanh_toan')
            ->groupByRaw('MONTH(ngaylaphoadon)')
            ->pluck('doanhthu', 'thang');

        $doanhThuTheoThang = [];
        for ($i = 1; $i <= 12; $i++) {
            $doanhThuTheoThang[] = (int) ($duLieuThang[$i] ?? 0);
        }

        // Gộp Đơn hàng Online + Hóa đơn bán tại quầy để hiển thị đầy đủ trên Dashboard
        $donOnline = DonHang::with(['TinhTrang', 'HoaDon'])
            ->orderByDesc('created_at')
            ->take(6)
            ->get()
            ->map(function ($dh) {
                $hdHopLe = $dh->HoaDon && $dh->HoaDon->trangthai === 'da_thanh_toan';

                return [
                    'ma' => $dh->madonhang,
                    'ma_phu' => $hdHopLe ? $dh->HoaDon->sohoadon : null,
                    'kenh' => 'Online',
                    'khach' => $dh->hoten_nguoinhan,
                    'sdt' => $dh->dienthoaigiaohang,
                    'thoigian' => $dh->created_at,
                    'tongtien' => $hdHopLe ? $dh->HoaDon->tongthanhtoan : $dh->tongtien,
                    'co_vat' => $hdHopLe,
                    'trangthai' => $hdHopLe ? 'Đã thanh toán' : ($dh->TinhTrang->tinhtrang ?? 'Không rõ'),
                    'badge' => $hdHopLe ? 'bg-success' : 'bg-secondary',
                    'url' => route('admin.donhang.sua', ['id' => $dh->id]),
                ];
            });

        $hdTaiQuay = HoaDon::whereNull('donhang_id')
            ->orderByDesc('ngaylaphoadon')
            ->take(6)
            ->get()
            ->map(function ($hd) {
                $label = match ($hd->trangthai) {
                    'da_thanh_toan' => 'Đã thanh toán',
                    'chua_thanh_toan' => 'Chưa thanh toán',
                    default => 'Đã hủy',
                };
                $badge = match ($hd->trangthai) {
                    'da_thanh_toan' => 'bg-success',
                    'chua_thanh_toan' => 'bg-warning text-dark',
                    default => 'bg-danger',
                };

                return [
                    'ma' => $hd->sohoadon,
                    'ma_phu' => null,
                    'kenh' => 'Tại quầy',
                    'khach' => $hd->ten_khachhang,
                    'sdt' => $hd->sodienthoai,
                    'thoigian' => $hd->ngaylaphoadon ?? $hd->created_at,
                    'tongtien' => $hd->tongthanhtoan,
                    'co_vat' => true,
                    'trangthai' => $label,
                    'badge' => $badge,
                    'url' => route('admin.hoadon.chitiet', ['id' => $hd->id]),
                ];
            });

        $giaoDichGanNhat = $donOnline->concat($hdTaiQuay)
            ->sortByDesc(fn ($item) => $item['thoigian'] ? $item['thoigian']->timestamp : 0)
            ->take(6)
            ->values();

        $sanPhamSapHet = SanPham::with('HangSanXuat')
            ->where('soluong', '<=', 10)
            ->orderBy('soluong')
            ->take(5)
            ->get();

        return view('admin.home', compact(
            'tongDoanhThu',
            'doanhThuOnline',
            'doanhThuTaiQuay',
            'donOnlineCount',
            'donTaiQuayCount',
            'tongDonHang',
            'donHangChoDuyet',
            'tongSanPham',
            'tongKhachHang',
            'lienHeChuaXuLy',
            'namHienTai',
            'doanhThuTheoThang',
            'giaoDichGanNhat',
            'sanPhamSapHet'
        ));
    }
}