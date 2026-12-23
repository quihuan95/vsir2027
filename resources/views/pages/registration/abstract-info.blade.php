@extends('layout.index')
@section('title', 'VSIR 2027 · Abstract Submission')
@section('heading', request()->query('lang') === 'en' ? 'Abstract Submission' : 'Báo cáo tóm tắt')
@section('subtitle', request()->query('lang') === 'en' ? 'Báo cáo tóm tắt' : 'Abstract Submission')
@section('content')
<nav class="language-nav" aria-label="Language">
  <a aria-current="{{ (request()->query('lang') === 'en') ? 'false' : 'page' }}" href="{{ route('abstract') }}">Tiếng Việt</a> <a aria-current="{{ (request()->query('lang') === 'en') ? 'page' : 'false' }}" href="{{ route('abstract', ['lang' => 'en']) }}">English</a>
</nav>
  @php
  $isEnglish = request()->query('lang') === 'en';
@endphp

<div class="content-panel abstract-guide">
  @if (session('success'))
    <div>
      @if ($isEnglish)
        <p>
          Thank you for registering for the 14th Congress of Vietnamese Society of Interventional Radiology Conference (VSIR 2027).
        </p>
        <p>
          You will receive a confirmation email regarding your registration shortly.
        </p>
        <p>
          If you require any further assistance, please feel free to contact us at
          <a href="mailto:info@vsir.vn">info@vsir.vn</a>
        </p>
      @else
        <p>
          Cảm ơn Qúy Đại biểu đã đăng ký Hội nghị điện quang can thiệp Việt Nam lần thứ 14 (VSIR2027)
        </p>
        <p>
          Bạn sẽ nhận được email thông báo về việc xác nhận đăng ký
        </p>
        <p>
          Nếu Qúy Đại biểu cần hỗ trợ thêm, vui lòng liên hệ chúng tôi qua email:
          <a href="mailto:info@vsir.vn">info@vsir.vn</a>
        </p>
      @endif
    </div>
  @else
    <div class="deadline-note">
      @if ($isEnglish)
        <p>
          ABSTRACT SUBMISSION DEADLINE:
          <span>MARCH
            10th, 2027, (23:59 GMT+7)</span>
        </p>
        <p>
          ABSTRACT ACCEPTANCE ANNOUNCEMENT:
          <span>MARCH
            15th, 2027</span>
        </p>
      @else
        <p>
          HẠN NỘP BÀI BÁO CÁO TÓM TẮT:
          <span>NGÀY 10
            THÁNG 3 NĂM 2027</span>
        </p>
        <p>
          THÔNG BÁO CHẤP NHẬN BÀI BÁO CÁO TÓM TẮT:
          <span>NGÀY 15
            THÁNG 3 NĂM 2027</span>
        </p>
      @endif
    </div>

    <div>
      <h4>{{ $isEnglish ? 'Abstract Category' : 'Chủ đề:' }}</h4>
      <ol>
        <li>IR: Interventional Radiology</li>
        <li>IO: Interventional Oncology</li>
        <li>INR: Interventional Neuroradiology</li>
        <li>Others</li>
      </ol>
    </div>

    <div>
      <h4>{{ $isEnglish ? 'Important Notes for Submission:' : 'Chú ý khi nộp bài:' }}</h4>
      <ol>
        @if ($isEnglish)
          <li>The abstract must contain a minimum of 500 words and a maximum of 1000 words (excluding the title and presenter information).</li>
          <li>Authors will receive a confirmation email from the Conference Organizing Committee. The official conference email is <a href="mailto:info@vsir.vn"
             >info@vsir.vn</a>. Please ensure that this email address is not marked as spam by your email provider.</li>
          <li>If you need to withdraw your submission or change the presenter, please send an official request via email to the Secretariat before 15 February 2027 (include
            the author's full name and the submitted abstract title).</li>
        @else
          <li>Bài báo cáo tóm tắt tối thiểu 500 từ và tối đa 1000 từ (không bao gồm tiêu đề và thông tin tác giả).</li>
          <li>Tác giả sẽ nhận được email phản hồi từ Ban tổ chức hội nghị. Email hội nghị là <a href="mailto:info@vsir.vn"
             >info@vsir.vn</a> vui lòng đảm bảo email không bị đánh dấu spam</li>
          <li>Nếu cần rút bài hoặc thay đổi người trình bày, vui lòng gửi thư chính thức qua email đến Ban Thư ký trước ngày 15 tháng 2 năm 2027 (ghi rõ họ tên tác giả và tên
            bài báo cáo đã nộp).</li>
        @endif
      </ol>
    </div>

    <div>
      @if ($isEnglish)
        <p><strong>Contact for Support:</strong></p>
        <p><strong>Conference Secretariat</strong></p>
        <p><strong>Ms. Quỳnh Anh (Alex Le)</strong></p>
        <p>Email: <a href="mailto:info@vsir.vn">info@vsir.vn</a></p>
        <p>Phone: <a href="tel:+84819697889">+84 819 697 889</a></p>
      @else
        <p><strong>Nếu cần hỗ trợ vui lòng liên hệ với Ban Thư ký Hội nghị:</strong></p>
        <p><strong>Ms. Quỳnh Anh (Alex Le)</strong></p>
        <p>Email: <a href="mailto:info@vsir.vn">info@vsir.vn</a></p>
        <p>SĐT: <a href="tel:+84819697889">+84 819 697 889</a></p>
      @endif
    </div>

    <div>
      <a href="{{ route($isEnglish ? 'registration.abstract-submission.international' : 'registration.abstract-submission') }}" class="congress-button">
        {{ $isEnglish ? 'ABSTRACT SUBMISSION' : 'ĐĂNG KÝ NỘP BÀI' }}
      </a>
    </div>
  @endif
</div>

@endsection
