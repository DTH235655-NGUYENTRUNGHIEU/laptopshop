@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center bg-white">
        <span class="fw-semibold">
            <i class="fa-solid fa-cash-register text-primary me-1"></i>
            Lập hóa đơn bán trực tiếp tại quầy
        </span>
        <a href="{{ route('admin.hoadon') }}" class="btn btn-secondary btn-sm">Quay lại danh sách</a>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.hoadon.bantaiquay') }}" method="post">
            @csrf

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label" for="sohoadon">Số hóa đơn <span class="text-danger">*</span></label>
                    <input type="text" class="form-control text-uppercase @error('sohoadon') is-invalid @enderror" id="sohoadon" name="sohoadon" value="{{ old('sohoadon', $soHoaDonGoiY) }}" required />
                    @error('sohoadon') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="ngaylaphoadon">Ngày giờ lập <span class="text-danger">*</span></label>
                    <input type="datetime-local" class="form-control @error('ngaylaphoadon') is-invalid @enderror" id="ngaylaphoadon" name="ngaylaphoadon" value="{{ old('ngaylaphoadon', date('Y-m-d\TH:i')) }}" required />
                    @error('ngaylaphoadon') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="phuongthuc_thanhtoan">Hình thức thanh toán <span class="text-danger">*</span></label>
                    <select class="form-select" id="phuongthuc_thanhtoan" name="phuongthuc_thanhtoan" required>
                        <option value="TIENMAT" {{ old('phuongthuc_thanhtoan') === 'TIENMAT' ? 'selected' : '' }}>Tiền mặt tại quầy</option>
                        <option value="CHUYENKHOAN" {{ old('phuongthuc_thanhtoan') === 'CHUYENKHOAN' ? 'selected' : '' }}>Chuyển khoản ngân hàng</option>
                        <option value="QUETTHE" {{ old('phuongthuc_thanhtoan') === 'QUETTHE' ? 'selected' : '' }}>Quẹt thẻ POS</option>
                        <option value="VNPAY" {{ old('phuongthuc_thanhtoan') === 'VNPAY' ? 'selected' : '' }}>VNPay QR</option>
                        <option value="MOMO" {{ old('phuongthuc_thanhtoan') === 'MOMO' ? 'selected' : '' }}>Ví MoMo</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="trangthai">Trạng thái thu tiền <span class="text-danger">*</span></label>
                    <select class="form-select" id="trangthai" name="trangthai" required>
                        <option value="da_thanh_toan" {{ old('trangthai', 'da_thanh_toan') === 'da_thanh_toan' ? 'selected' : '' }}>Đã thanh toán</option>
                        <option value="chua_thanh_toan" {{ old('trangthai') === 'chua_thanh_toan' ? 'selected' : '' }}>Chưa thanh toán (Công nợ)</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="ten_khachhang">Tên khách hàng <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('ten_khachhang') is-invalid @enderror" id="ten_khachhang" name="ten_khachhang" value="{{ old('ten_khachhang') }}" placeholder="VD: Nguyễn Văn An" required />
                    @error('ten_khachhang') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="sodienthoai">Số điện thoại <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('sodienthoai') is-invalid @enderror" id="sodienthoai" name="sodienthoai" value="{{ old('sodienthoai') }}" placeholder="VD: 0909123456" required />
                    @error('sodienthoai') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="diachi">Địa chỉ <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('diachi') is-invalid @enderror" id="diachi" name="diachi" value="{{ old('diachi', 'Mua trực tiếp tại cửa hàng') }}" required />
                    @error('diachi') <div class="invalid-feedback"><strong>{{ $message }}</strong></div> @enderror
                </div>

                <div class="col-md-5">
                    <label class="form-label" for="ten_congty">Tên công ty xuất VAT (nếu có)</label>
                    <input type="text" class="form-control" id="ten_congty" name="ten_congty" value="{{ old('ten_congty') }}" placeholder="Bỏ trống nếu xuất cho cá nhân" />
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="masothue">Mã số thuế</label>
                    <input type="text" class="form-control" id="masothue" name="masothue" value="{{ old('masothue') }}" />
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="email_nhanhoadon">Email nhận hóa đơn điện tử</label>
                    <input type="email" class="form-control" id="email_nhanhoadon" name="email_nhanhoadon" value="{{ old('email_nhanhoadon') }}" />
                </div>

                <div class="col-12">
                    <label class="form-label" for="ghichu">Ghi chú hóa đơn</label>
                    <input type="text" class="form-control" id="ghichu" name="ghichu" value="{{ old('ghichu') }}" placeholder="VD: Khách mua trực tiếp tại cửa hàng, tặng kèm balo và chuột không dây..." />
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="text-primary mb-0">Danh sách Laptop xuất bán (Mỗi dòng tương ứng 1 máy & 1 Serial)</h6>
                <button type="button" class="btn btn-outline-primary btn-sm" id="btnAddMay">
                    <i class="fa-solid fa-plus"></i> Thêm máy xuất bán
                </button>
            </div>

            <div class="table-responsive mb-3">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="42%">Mẫu Laptop <span class="text-danger">*</span></th>
                            <th width="24%">Serial Number / Service Tag</th>
                            <th width="10%" class="text-center">Bảo hành</th>
                            <th width="19%" class="text-end">Đơn giá bán (VNĐ) <span class="text-danger">*</span></th>
                            <th width="5%" class="text-center">Xóa</th>
                        </tr>
                    </thead>
                    <tbody id="bodyMayBan"></tbody>
                    <tfoot class="table-light">
                        <tr>
                            <td colspan="3" class="text-end">Tạm tính:</td>
                            <td class="text-end fw-semibold" id="txtTamTinh">0đ</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end align-middle">Giảm giá trực tiếp (VNĐ):</td>
                            <td class="text-end">
                                <input type="number" name="tiengiam" id="inputTienGiam" class="form-control form-control-sm text-end" min="0" step="10000" value="{{ old('tiengiam', 0) }}" />
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end align-middle">Thuế suất VAT (%):</td>
                            <td class="text-end">
                                <input type="number" name="thue_vat_phantram" id="inputVat" class="form-control form-control-sm text-end" min="0" max="20" value="{{ old('thue_vat_phantram', 10) }}" required />
                            </td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end">Tiền thuế VAT:</td>
                            <td class="text-end" id="txtTienVat">0đ</td>
                            <td></td>
                        </tr>
                        <tr>
                            <td colspan="3" class="text-end fw-bold fs-6">Tổng tiền thanh toán:</td>
                            <td class="text-end fw-bold text-danger fs-5" id="txtTongThanhToan">0đ</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-check-circle"></i> Xác nhận lập hóa đơn & Trừ kho
            </button>
            <a href="{{ route('admin.hoadon') }}" class="btn btn-secondary">Hủy bỏ</a>
        </form>
    </div>
</div>

<template id="tplMayBan">
    <tr>
        <td>
            <select name="sanpham_id[]" class="form-select form-select-sm select-laptop" required>
                <option value="">-- Chọn mẫu Laptop trong kho --</option>
                @foreach($sanpham as $sp)
                    @php $giaBan = $sp->giakhuyenmai ?? $sp->dongia; @endphp
                    <option value="{{ $sp->id }}" data-gia="{{ $giaBan }}" data-bh="{{ $sp->baohanh }}">
                        [{{ $sp->masanpham }}] {{ $sp->tensanpham }} (Tồn: {{ $sp->soluong }})
                    </option>
                @endforeach
            </select>
        </td>
        <td>
            <input type="text" name="serial_number[]" class="form-control form-control-sm text-uppercase" placeholder="Để trống sẽ tự sinh S/N" />
        </td>
        <td class="text-center small cell-bh">12 tháng</td>
        <td>
            <input type="number" name="dongia[]" class="form-control form-control-sm text-end input-dongia" min="0" step="10000" value="0" required />
        </td>
        <td class="text-center">
            <button type="button" class="btn btn-outline-danger btn-sm btn-xoa-dong" title="Xóa dòng">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </td>
    </tr>
</template>
@endsection

@section('javascript')
<script>
    const tbodyMay = document.getElementById('bodyMayBan');
    const tplMay = document.getElementById('tplMayBan');
    const inputTienGiam = document.getElementById('inputTienGiam');
    const inputVat = document.getElementById('inputVat');

    function formatTien(n) {
        return Number(n || 0).toLocaleString('vi-VN') + 'đ';
    }

    function capNhatTongTien() {
        let tamTinh = 0;
        tbodyMay.querySelectorAll('.input-dongia').forEach((inp) => {
            tamTinh += parseInt(inp.value, 10) || 0;
        });

        const giam = Math.min(parseInt(inputTienGiam.value, 10) || 0, tamTinh);
        const sauGiam = Math.max(0, tamTinh - giam);
        const vatPhanTram = parseInt(inputVat.value, 10) || 0;
        const tienVat = Math.round(sauGiam * vatPhanTram / 100);
        const tongCong = sauGiam + tienVat;

        document.getElementById('txtTamTinh').textContent = formatTien(tamTinh);
        document.getElementById('txtTienVat').textContent = formatTien(tienVat);
        document.getElementById('txtTongThanhToan').textContent = formatTien(tongCong);
    }

    function themDongMay() {
        const clone = tplMay.content.cloneNode(true);
        const tr = clone.querySelector('tr');
        const selectLaptop = tr.querySelector('.select-laptop');
        const inputGia = tr.querySelector('.input-dongia');
        const cellBh = tr.querySelector('.cell-bh');

        selectLaptop.addEventListener('change', function () {
            const opt = this.options[this.selectedIndex];
            if (opt && opt.dataset.gia) {
                inputGia.value = opt.dataset.gia;
                cellBh.textContent = (opt.dataset.bh || 12) + ' tháng';
            } else {
                inputGia.value = 0;
                cellBh.textContent = '12 tháng';
            }
            capNhatTongTien();
        });

        inputGia.addEventListener('input', capNhatTongTien);

        tr.querySelector('.btn-xoa-dong').addEventListener('click', function () {
            if (tbodyMay.querySelectorAll('tr').length > 1) {
                tr.remove();
                capNhatTongTien();
            }
        });

        tbodyMay.appendChild(tr);
        capNhatTongTien();
    }

    document.getElementById('btnAddMay').addEventListener('click', themDongMay);
    inputTienGiam.addEventListener('input', capNhatTongTien);
    inputVat.addEventListener('input', capNhatTongTien);
    themDongMay();
</script>
@endsection