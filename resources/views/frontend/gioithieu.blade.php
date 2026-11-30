@extends('layouts.frontend')

@section('title', 'Giới thiệu về ' . config('app.name', 'LaptopShop'))

@section('content')
<div class="container pt-3 pb-5">
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}" class="text-decoration-none">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Giới thiệu</li>
        </ol>
    </nav>

    {{-- 1. HERO BANNER GIỚI THIỆU --}}
    <div class="card border-0 shadow-sm overflow-hidden mb-4">
        <div class="card-body p-4 p-lg-5 bg-primary bg-gradient text-white">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-white text-primary fw-semibold px-3 py-2 mb-3">
                        <i class="fa-solid fa-shield-halved me-1"></i> HỆ THỐNG BÁN LẺ LAPTOP CHÍNH HÃNG
                    </span>
                    <h1 class="h2 fw-bold mb-3">
                        Về hệ thống bán lẻ {{ config('app.name', 'LaptopShop') }}
                    </h1>
                    <p class="mb-4 opacity-90 lh-lg">
                        <strong>{{ config('app.name', 'LaptopShop') }}</strong> là nền tảng thương mại điện tử chuyên cung cấp các dòng máy tính xách tay chính hãng dành cho sinh viên, nhân viên văn phòng, lập trình viên, kiến trúc sư đồ họa và game thủ chuyên nghiệp. Chúng tôi cam kết minh bạch tuyệt đối về cấu hình phần cứng, nguồn gốc phân phối, hóa đơn VAT đầy đủ và chế độ bảo hành điện tử theo mã Serial Number từng sản phẩm.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('frontend.sanpham') }}" class="btn btn-light text-primary fw-semibold px-4">
                            <i class="fa-solid fa-laptop me-1"></i> Khám phá danh mục Laptop
                        </a>
                        @if(Route::has('frontend.baohanh'))
                            <a href="{{ route('frontend.baohanh') }}" class="btn btn-outline-light px-4">
                                <i class="fa-solid fa-magnifying-glass-chart me-1"></i> Tra cứu bảo hành S/N
                            </a>
                        @endif
                        <a href="{{ route('frontend.lienhe') }}" class="btn btn-outline-light px-4">
                            <i class="fa-solid fa-headset me-1"></i> Liên hệ tư vấn
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="bg-white text-dark rounded-4 p-4 shadow-sm">
                        <h2 class="h6 fw-bold text-primary text-uppercase mb-3">
                            <i class="fa-solid fa-circle-check me-1"></i> Cam kết chuẩn hệ thống
                        </h2>
                        <ul class="list-unstyled small mb-0 d-grid gap-2">
                            <li class="d-flex align-items-start gap-2">
                                <i class="fa-solid fa-check text-success mt-1"></i>
                                <span>100% Laptop mới nguyên seal, đầy đủ chứng từ xuất xứ và hóa đơn VAT.</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="fa-solid fa-check text-success mt-1"></i>
                                <span>Quản lý mã <strong>Serial Number / Service Tag</strong> trên từng hóa đơn bán hàng.</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="fa-solid fa-check text-success mt-1"></i>
                                <span>Hỗ trợ trả góp 0%, ưu đãi Voucher riêng cho học sinh – sinh viên.</span>
                            </li>
                            <li class="d-flex align-items-start gap-2">
                                <i class="fa-solid fa-check text-success mt-1"></i>
                                <span>Giao hàng toàn quốc, kiểm tra máy trước khi thanh toán.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. THỐNG KÊ NỔI BẬT --}}
    <div class="row g-3 text-center mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 p-lg-4">
                    <div class="text-primary mb-2"><i class="fa-solid fa-laptop fa-2x"></i></div>
                    <div class="fs-2 fw-bold text-primary">{{ $tongLaptop ?? 13 }}+</div>
                    <div class="small text-muted">Mẫu Laptop đang kinh doanh</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 p-lg-4">
                    <div class="text-success mb-2"><i class="fa-solid fa-award fa-2x"></i></div>
                    <div class="fs-2 fw-bold text-success">{{ $tongHang ?? 8 }}</div>
                    <div class="small text-muted">Thương hiệu đối tác chính hãng</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 p-lg-4">
                    <div class="text-warning mb-2"><i class="fa-solid fa-microchip fa-2x"></i></div>
                    <div class="fs-2 fw-bold text-dark">10</div>
                    <div class="small text-muted">Thông số kỹ thuật minh bạch</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-3 p-lg-4">
                    <div class="text-danger mb-2"><i class="fa-solid fa-file-invoice-dollar fa-2x"></i></div>
                    <div class="fs-2 fw-bold text-danger">100%</div>
                    <div class="small text-muted">Hóa đơn VAT & Bảo hành S/N</div>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. CÂU CHUYỆN THƯƠNG HIỆU & SỨ MỆNH --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-primary-subtle text-primary p-2 rounded-3">
                            <i class="fa-solid fa-building fa-lg"></i>
                        </span>
                        <h2 class="h5 fw-bold mb-0">Câu chuyện hình thành</h2>
                    </div>
                    <p class="text-secondary small lh-lg mb-3">
                        Trên thị trường máy tính xách tay hiện nay, người dùng thường gặp nhiều khó khăn khi đối chiếu thông số kỹ thuật giữa hàng trăm mã máy khác nhau như thế hệ CPU, chuẩn RAM DDR5, tốc độ SSD NVMe, card đồ họa rời hay thông số độ phủ màu màn hình.
                    </p>
                    <p class="text-secondary small lh-lg mb-0">
                        <strong>{{ config('app.name', 'LaptopShop') }}</strong> ra đời nhằm chuẩn hóa toàn bộ quy trình từ khâu nhập kho từ các nhà phân phối lớn, công khai đầy đủ 10 thông số cấu hình thực tế đến việc quản lý bảo hành điện tử theo từng số Serial Number, giúp khách hàng yên tâm tuyệt đối khi mua sắm trực tuyến lẫn tại cửa hàng.
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-success-subtle text-success p-2 rounded-3">
                            <i class="fa-solid fa-bullseye fa-lg"></i>
                        </span>
                        <h2 class="h5 fw-bold mb-0">Sứ mệnh & Định hướng phục vụ</h2>
                    </div>
                    <p class="text-secondary small lh-lg mb-3">
                        Chúng tôi không đơn thuần cung cấp một chiếc máy tính, mà hướng tới giải pháp công nghệ phù hợp nhất với ngân sách và mục đích sử dụng của từng nhóm khách hàng:
                    </p>
                    <ul class="small text-secondary lh-lg mb-0">
                        <li><strong>Học sinh – Sinh viên:</strong> Các dòng laptop mỏng nhẹ, pin bền bỉ, hiệu năng ổn định cho học tập và lập trình kèm chương trình trợ giá theo mã ưu đãi.</li>
                        <li><strong>Văn phòng – Doanh nghiệp:</strong> Thiết bị đề cao tính bảo mật, độ bền chuẩn doanh nghiệp, xuất đầy đủ hóa đơn VAT điện tử.</li>
                        <li><strong>Đồ họa – Gaming chuyên nghiệp:</strong> Cấu hình hiệu năng cao trang bị GPU rời mạnh mẽ, tản nhiệt tối ưu và màn hình tần số quét cao.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- 4. GIÁ TRỊ CỐT LÕI (6 LỢI THẾ CẠNH TRANH) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 p-lg-5">
            <div class="text-center mb-4">
                <h2 class="h4 fw-bold text-dark mb-2">6 Giá trị cốt lõi tại {{ config('app.name', 'LaptopShop') }}</h2>
                <p class="text-muted small mb-0">Nền tảng tạo nên sự tin cậy trong từng sản phẩm và dịch vụ hậu mãi</p>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100 bg-light-subtle">
                        <div class="text-primary fw-bold mb-2">
                            <i class="fa-solid fa-sliders me-2"></i>1. Minh bạch 10 thông số kỹ thuật
                        </div>
                        <p class="small text-secondary mb-0 lh-base">
                            Công khai chi tiết từ CPU, RAM, Ổ cứng SSD, Card đồ họa, Màn hình, Hệ điều hành, Pin đến Trọng lượng thực tế và Màu sắc của từng mã SKU.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100 bg-light-subtle">
                        <div class="text-success fw-bold mb-2">
                            <i class="fa-solid fa-barcode me-2"></i>2. Quản lý bảo hành theo Serial Number
                        </div>
                        <p class="small text-secondary mb-0 lh-base">
                            Mỗi laptop xuất kho đều được lưu vết mã Serial Number / Service Tag trên hóa đơn VAT, hỗ trợ tra cứu hạn bảo hành và gửi yêu cầu sửa chữa online.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100 bg-light-subtle">
                        <div class="text-danger fw-bold mb-2">
                            <i class="fa-solid fa-warehouse me-2"></i>3. Nguồn hàng chính hãng, rõ xuất xứ
                        </div>
                        <p class="small text-secondary mb-0 lh-base">
                            Sản phẩm được nhập kho trực tiếp từ các nhà phân phối ủy quyền chính thức tại Việt Nam, kiểm soát tồn kho minh bạch theo thời gian thực.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100 bg-light-subtle">
                        <div class="text-warning fw-bold mb-2">
                            <i class="fa-solid fa-tags me-2"></i>4. Ưu đãi thiết thực & Mã giảm giá
                        </div>
                        <p class="small text-secondary mb-0 lh-base">
                            Thường xuyên triển khai các chiến dịch trợ giá tựu trường, giảm giá trực tiếp bằng Voucher khi đặt hàng và chính sách trả góp 0% linh hoạt.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100 bg-light-subtle">
                        <div class="text-info fw-bold mb-2">
                            <i class="fa-solid fa-truck-fast me-2"></i>5. Đặt hàng nhanh & Theo dõi đơn 24/7
                        </div>
                        <p class="small text-secondary mb-0 lh-base">
                            Trải nghiệm giỏ hàng mượt mà, gửi email xác nhận đơn tự động và cập nhật trạng thái xử lý đơn hàng minh bạch ngay trong tài khoản khách hàng.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100 bg-light-subtle">
                        <div class="text-primary fw-bold mb-2">
                            <i class="fa-solid fa-screwdriver-wrench me-2"></i>6. Hỗ trợ kỹ thuật trọn đời máy
                        </div>
                        <p class="small text-secondary mb-0 lh-base">
                            Miễn phí vệ sinh bảo dưỡng định kỳ, cài đặt phần mềm học tập – văn phòng bản quyền và hỗ trợ nâng cấp RAM/SSD không tính công lắp đặt.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 5. DANH MỤC PHÂN KHÚC & THƯƠNG HIỆU ĐỐI TÁC (DỮ LIỆU ĐỘNG TỪ CSDL) --}}
    @if((isset($navLoaiSanPham) && $navLoaiSanPham->count() > 0) || (isset($navHangSanXuat) && $navHangSanXuat->count() > 0))
    <div class="row g-4 mb-4">
        @if(isset($navLoaiSanPham) && $navLoaiSanPham->count() > 0)
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">
                        <i class="fa-solid fa-layer-group text-primary me-2"></i>Phân khúc Laptop kinh doanh
                    </h2>
                    <div class="list-group list-group-flush">
                        @foreach($navLoaiSanPham as $loai)
                            <a href="{{ route('frontend.sanpham.phanloai', ['tenloai_slug' => $loai->tenloai_slug]) }}"
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0">
                                <div>
                                    <div class="fw-semibold small text-dark">{{ $loai->tenloai }}</div>
                                    @if(!empty($loai->mota))
                                        <div class="text-muted" style="font-size: 0.78rem;">{{ Str::limit($loai->mota, 75) }}</div>
                                    @endif
                                </div>
                                <i class="fa-solid fa-chevron-right small text-muted"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

        @if(isset($navHangSanXuat) && $navHangSanXuat->count() > 0)
        <div class="{{ (isset($navLoaiSanPham) && $navLoaiSanPham->count() > 0) ? 'col-lg-7' : 'col-12' }}">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold mb-3">
                        <i class="fa-solid fa-handshake text-success me-2"></i>Thương hiệu đối tác chính hãng
                    </h2>
                    <p class="small text-muted mb-3">
                        Chọn thương hiệu bên dưới để xem toàn bộ các mẫu laptop và cấu hình đang sẵn hàng tại hệ thống:
                    </p>
                    <div class="row g-2">
                        @foreach($navHangSanXuat as $hang)
                            <div class="col-6 col-sm-4 col-md-3">
                                <a href="{{ route('frontend.sanpham.hang', ['tenhang_slug' => $hang->tenhang_slug]) }}"
                                   class="btn btn-outline-secondary w-100 text-start p-2 h-100 d-flex flex-column justify-content-center">
                                    <span class="fw-bold small text-dark">{{ $hang->tenhang }}</span>
                                    @if(!empty($hang->quocgia))
                                        <span class="text-muted" style="font-size: 0.75rem;">{{ $hang->quocgia }}</span>
                                    @endif
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
    @endif

    {{-- 6. QUY TRÌNH MUA SẮM & HẬU MÃI 4 BƯỚC --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4 p-lg-5">
            <h2 class="h5 fw-bold text-center mb-4">Quy trình mua sắm & Bảo hành minh bạch 4 bước</h2>
            <div class="row g-3">
                <div class="col-sm-6 col-lg-3">
                    <div class="border rounded-3 p-3 h-100 text-center">
                        <span class="badge rounded-pill bg-primary mb-2 px-3 py-2">Bước 1</span>
                        <h3 class="h6 fw-bold">Chọn & So sánh máy</h3>
                        <p class="small text-muted mb-0">Lọc nhanh theo hãng, nhu cầu, tầm giá và đối chiếu 10 thông số cấu hình chi tiết.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="border rounded-3 p-3 h-100 text-center">
                        <span class="badge rounded-pill bg-primary mb-2 px-3 py-2">Bước 2</span>
                        <h3 class="h6 fw-bold">Đặt hàng & Nhập ưu đãi</h3>
                        <p class="small text-muted mb-0">Áp dụng mã khuyến mãi tại giỏ hàng và nhận email xác nhận đơn hàng tự động.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="border rounded-3 p-3 h-100 text-center">
                        <span class="badge rounded-pill bg-primary mb-2 px-3 py-2">Bước 3</span>
                        <h3 class="h6 fw-bold">Xuất hóa đơn VAT & S/N</h3>
                        <p class="small text-muted mb-0">Kiểm tra nguyên seal, xuất hóa đơn VAT kèm mã Serial Number định danh từng máy.</p>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="border rounded-3 p-3 h-100 text-center">
                        <span class="badge rounded-pill bg-success mb-2 px-3 py-2">Bước 4</span>
                        <h3 class="h6 fw-bold">Bảo hành điện tử 24/7</h3>
                        <p class="small text-muted mb-0">Tra cứu thời hạn bảo hành bằng S/N hoặc gửi yêu cầu hỗ trợ kỹ thuật trực tuyến.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 7. THÔNG TIN LIÊN HỆ & KÊU GỌI HÀNH ĐỘNG --}}
    <div class="card border-0 shadow-sm bg-light">
        <div class="card-body p-4 d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <h2 class="h5 fw-bold mb-1">Cần tư vấn cấu hình phù hợp với nhu cầu học tập & công việc?</h2>
                <p class="small text-muted mb-0">
                    <i class="fa-solid fa-phone text-primary me-1"></i> Hotline tư vấn: <strong>0909 123 456</strong> (8:00 – 21:00 hàng ngày)  | 
                    <i class="fa-solid fa-truck text-success me-1"></i> Miễn phí giao hàng toàn quốc
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('frontend.sanpham') }}" class="btn btn-primary">
                    <i class="fa-solid fa-laptop me-1"></i> Xem danh mục Laptop
                </a>
                <a href="{{ route('frontend.baiviet') }}" class="btn btn-outline-secondary">
                    <i class="fa-solid fa-newspaper me-1"></i> Tin tức & Tư vấn
                </a>
                <a href="{{ route('frontend.lienhe') }}" class="btn btn-outline-primary">
                    <i class="fa-solid fa-paper-plane me-1"></i> Gửi yêu cầu tư vấn
                </a>
            </div>
        </div>
    </div>
</div>
@endsection