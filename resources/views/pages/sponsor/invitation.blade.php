@extends('layout.index')

@php
  $english = request()->query('lang') === 'en';
  $title = $english ? 'Sponsorship Invitation' : 'Thư mời tài trợ';
  $pdf = $english ? 'pdf/vsir-2027-sponsorship-en.pdf' : 'pdf/vsir-2027-sponsorship-vi.pdf';
  $tiers = [
    [$english ? 'Diamond' : 'Kim cương', 600, 8, 5, 7],
    [$english ? 'Gold' : 'Vàng', 400, 6, 4, 5],
    [$english ? 'Silver' : 'Bạc', 300, 4, 3, 4],
    [$english ? 'Bronze' : 'Đồng', 200, 2, 2, 3],
    [$english ? 'Co-sponsor' : 'Đồng tài trợ', 100, '—', 2, 2],
  ];
@endphp

@section('title', $title)
@section('content')
  <nav class="language-nav" aria-label="{{ $english ? 'Language' : 'Ngôn ngữ' }}">
    <a lang="vi" aria-current="{{ $english ? 'false' : 'page' }}" href="{{ route('sponsor.invitation') }}">Tiếng Việt</a>
    <a lang="en" aria-current="{{ $english ? 'page' : 'false' }}" href="{{ route('sponsor.invitation', ['lang' => 'en']) }}">English</a>
  </nav>

  <article class="content-panel sponsor-invitation">
    <p>{{ $english ? 'No. 01/TMTT-VSIR2027 · Hanoi, 6 November 2026' : 'Số 01/TMTT-VSIR2027 · Hà Nội, ngày 06 tháng 11 năm 2026' }}</p>
    @if($english)
      <h2>14th Congress of the Vietnamese Society of Interventional Radiology</h2>
      <p>Dear prospective sponsor,</p>
      <p>The Vietnamese Society of Interventional Radiology (VSIR), part of the Vietnamese Society of Radiology and Nuclear Medicine (VSRNM), cordially invites your company to sponsor VSIR 2027.</p>
      <p><strong>17–18 April 2027</strong><br>Anya Premier Beachfront Hotel Quy Nhon, 44 An Duong Vuong, Quy Nhon Nam Ward, Gia Lai Province, Vietnam</p>
      <p>The annual VSIR Congress is a leading scientific forum for interventional radiology, bringing together experts, physicians, researchers, lecturers and healthcare businesses from across Vietnam. This year's programme will feature scientific updates, demonstrations of new techniques, satellite symposia, panel discussions and an exhibition of medical equipment and technology. Participants can exchange expertise, share clinical experience and build relationships with industry partners.</p>
      <p>Your support will contribute to the success of the congress and give your company an opportunity to promote its brand, present products and solutions and expand its network within Vietnam's interventional radiology community.</p>
      <p>The sponsorship packages and benefits are detailed below. The Organizing Committee looks forward to welcoming your company as a sponsor of VSIR 2027.</p>
    @else
      <h2>Hội nghị Khoa học Điện quang Can thiệp Việt Nam Toàn quốc lần thứ 14</h2>
      <p>Kính gửi Quý đơn vị,</p>
      <p>Chi hội Điện quang Can thiệp Việt Nam (VSIR) thuộc Hội Điện quang và Y học hạt nhân Việt Nam (VSRNM) trân trọng kính mời Quý đơn vị hợp tác với vai trò nhà tài trợ cho Hội nghị Khoa học Điện quang Can thiệp Việt Nam Toàn quốc lần thứ 14.</p>
      <p><strong>Ngày 17–18 tháng 4 năm 2027</strong><br>Khách sạn Anya Premier Beachfront Quy Nhơn, 44 An Dương Vương, phường Quy Nhơn Nam, tỉnh Gia Lai</p>
      <p>Hội nghị thường niên của VSIR là diễn đàn khoa học có uy tín hàng đầu trong lĩnh vực Điện quang Can thiệp, quy tụ các chuyên gia, bác sĩ, nhà nghiên cứu, giảng viên và các doanh nghiệp hoạt động trong ngành y tế trên toàn quốc. Chương trình năm nay dự kiến bao gồm các báo cáo khoa học cập nhật, trình diễn kỹ thuật mới, hội thảo vệ tinh, thảo luận chuyên đề và khu vực triển lãm thiết bị – công nghệ y tế. Đây là cơ hội quan trọng để giao lưu chuyên môn, chia sẻ kinh nghiệm lâm sàng và kết nối giữa giới chuyên môn với doanh nghiệp.</p>
      <p>Sự đồng hành của Quý đơn vị sẽ đóng góp thiết thực vào thành công của hội nghị, đồng thời mang lại nhiều lợi ích trong việc quảng bá thương hiệu, giới thiệu sản phẩm – giải pháp và mở rộng mạng lưới hợp tác với cộng đồng Điện quang Can thiệp Việt Nam.</p>
      <p>Chúng tôi gửi kèm thông tin chi tiết về các gói tài trợ và quyền lợi tương ứng. Rất mong Quý đơn vị quan tâm và đồng hành cùng chúng tôi trong sự kiện quan trọng này.</p>
    @endif
    <p class="sponsor-signature">{{ $english ? 'Best regards,' : 'Trân trọng,' }}<br>
      <strong>{{ $english ? 'Assoc. Prof. Vu Dang Luu' : 'PGS.TS. Vũ Đăng Lưu' }}</strong><br>
      {{ $english ? 'Chair of the Organizing Committee' : 'Trưởng Ban tổ chức' }}<br>
      {{ $english ? 'Vice President and General Secretary of VSRNM' : 'Phó Chủ tịch kiêm Tổng Thư ký VSRNM' }}<br>
      {{ $english ? 'President of VSIR' : 'Chủ tịch Chi hội Điện quang Can thiệp Việt Nam' }}
    </p>
    <p><a class="congress-button" href="{{ asset($pdf) }}" download>{{ $english ? 'Download sponsorship invitation (PDF)' : 'Tải thư mời tài trợ (PDF)' }}</a></p>

    <h2>{{ $english ? 'Sponsorship levels and benefits' : 'Hạng tài trợ và quyền lợi' }}</h2>
    <p>{{ $english ? 'Complimentary delegate registrations and company invitations include the congress and Gala Dinner.' : 'Đại biểu được mời miễn phí và đại diện doanh nghiệp có vé mời đều được tham dự hội nghị và Gala Dinner.' }}</p>
    <div class="table-responsive">
      <table class="fee-table">
        <thead>
          <tr>
            <th scope="col">{{ $english ? 'Level' : 'Hạng' }}</th>
            <th scope="col">{{ $english ? 'Value (VND)' : 'Giá trị (VNĐ)' }}</th>
            <th scope="col">{{ $english ? 'Free registrations' : 'Đại biểu miễn phí' }}</th>
            <th scope="col">{{ $english ? 'Company invitations' : 'Vé mời đại diện hãng' }}</th>
            <th scope="col">{{ $english ? 'Exhibition staff' : 'Nhân viên gian hàng' }}</th>
          </tr>
        </thead>
        <tbody>
          @foreach($tiers as [$name, $millions, $delegates, $passes, $staff])
            <tr>
              <th scope="row">{{ $name }}</th>
              <td>{{ $millions }}{{ $english ? ',000,000' : '.000.000' }}</td>
              <td>{{ $delegates }}</td>
              <td>{{ $passes }}</td>
              <td>{{ $staff }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    @include('pages.sponsor.partials.benefits')
    @if($english)
      <p>Additional exhibition staff cost VND 500,000 per person, including lunch. Gala Dinner tickets are separate.</p>
      <h2>Additional sponsorship options</h2>
      <p><strong>Full-colour A4 advertisement · VND 20,000,000 per page</strong><br>Submit artwork and copy to the Organizing Committee at least 30 days before the congress for publication in the official proceedings or programme handbook.</p>
      <p><strong>Luncheon symposium (1 hour) · VND 50,000,000</strong><br>Send the topic, detailed programme, chairs and speakers to the organizers at least 45 days before the congress.</p>
      <p><strong>Teaching points (2 hours) · VND 50,000,000 per session</strong><br>Send the topic, detailed programme, chairs and speakers to the organizers at least 45 days before the congress. Two complimentary passes are included for service staff.</p>
      <h2>Bank transfer</h2>
      <p>Account holder — Hoi Dien Quang Va Y Hoc Hat Nhan Viet Nam<br>VietinBank, Hai Ba Trung Branch, Dong Tam Office<br>46 Pho Vong, Bach Mai Ward, Hanoi<br>VND account number — 112003035076<br>Tax identification number — 0111289806<br>Transfer reference — VSIR2027 – Company name – Type of sponsorship</p>
      <h2>Contact</h2>
      <p>Office of the Vietnamese Society of Radiology and Nuclear Medicine, B1, Building Q, Radiology Center, Bach Mai Hospital, 78 Giai Phong Street, Kim Lien Ward, Hanoi</p>
    @else
      <p>Phí cho mỗi nhân viên gian hàng vượt số lượng trên là 500.000 VNĐ, đã bao gồm bữa trưa. Vé Gala Dinner tính riêng.</p>
      <h2>Các hình thức tài trợ khác</h2>
      <p><strong>Quảng cáo A4 in màu · 20.000.000 VNĐ/trang</strong><br>Vui lòng gửi hình ảnh và nội dung quảng cáo trước hội nghị ít nhất 30 ngày để in trên một trang A4 màu trong kỷ yếu hoặc tài liệu chương trình chính thức của hội nghị.</p>
      <p><strong>Hội thảo trưa (1 giờ) · 50.000.000 VNĐ</strong><br>Vui lòng gửi chủ đề, nội dung chi tiết, danh sách chủ tọa và báo cáo viên trước hội nghị ít nhất 45 ngày.</p>
      <p><strong>Hội thảo vệ tinh (2 giờ) · 50.000.000 VNĐ</strong><br>Vui lòng gửi chủ đề, nội dung chi tiết, danh sách chủ tọa và báo cáo viên trước hội nghị ít nhất 45 ngày. Nhân viên hãng phục vụ hội thảo được cấp hai vé miễn phí.</p>
      <h2>Thông tin chuyển khoản</h2>
      <p>Chủ tài khoản — Hội Điện quang và Y học hạt nhân Việt Nam<br>VietinBank, Chi nhánh Hai Bà Trưng, Phòng giao dịch Đồng Tâm<br>46 Phố Vọng, phường Bạch Mai, Hà Nội<br>Số tài khoản VNĐ — 112003035076<br>Mã số thuế — 0111289806<br>Nội dung chuyển khoản — VSIR2027 – Tên công ty – Loại tài trợ</p>
      <h2>Liên hệ</h2>
      <p>Văn phòng Chi hội Điện quang Can thiệp Việt Nam, tầng B1 nhà Q, Trung tâm Điện quang, Bệnh viện Bạch Mai, 78 Giải Phóng, phường Kim Liên, Hà Nội</p>
    @endif
    <p><a href="mailto:info@vsir.vn">info@vsir.vn</a> · <a href="tel:+84838350776">+84 838 350 776</a></p>
    <p>{{ $english ? 'Thank you for your interest. We look forward to working with you.' : 'Xin trân trọng cảm ơn và mong nhận được sự hợp tác của Quý đơn vị.' }}</p>
    @include('pages.sponsor.partials.registration-fees')
  </article>
@endsection
