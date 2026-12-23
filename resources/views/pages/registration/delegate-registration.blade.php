@extends('layout.index')
@section('title', 'Đăng ký · Registration')
@section('heading', $isInternational ? 'Registration' : 'Đăng ký tham dự')
@section('subtitle', $isInternational ? 'Đăng ký tham dự' : 'Registration')
@section('content')
<nav class="language-nav" aria-label="Language">
  <a aria-current="{{ ($isInternational) ? 'false' : 'page' }}" href="{{ route('registration') }}">Tiếng Việt</a> <a aria-current="{{ ($isInternational) ? 'page' : 'false' }}" href="{{ route('registration.international-registration') }}">English</a>
</nav>
@if($recaptchaSiteKey)
@push('header')
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
@endpush
@endif
<div class="form-container">
	@if($isInternational)
		<!-- English Content - Notice Only -->
		<div class="notice-message">
			<h2>Registration Notice</h2>
			<p><strong>This registration is currently only available for Vietnamese participants.</strong></p>
			<p>If you are an international participant, please contact the conference secretariat for registration information.</p>
			<p>For inquiries, please email: <strong>info@vsir.vn</strong></p>
		</div>
	@else
	<!-- Vietnamese Form: LOCAL REGISTRATION -->
	<form action="{{ route('registration.submit') }}" id="payment-registration" method="POST" enctype="multipart/form-data">
		@csrf
        <input type="hidden" name="scope" value="domestic">
        @if ($errors->any())
          <ul class="alert alert-danger">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        @endif

		<!-- Thông tin chung -->
		<div class="form-section">
			<h3>Thông tin chung</h3>

			<div class="form-group">
				<label>Chức Danh <sup>*</sup></label>
				<div class="radio-group title-radio-group">
					<label class="radio-inline">
						<input type="radio" name="title" value="GS.TS." required> GS.TS.
					</label>
					<label class="radio-inline">
						<input type="radio" name="title" value="PGS.TS."> PGS.TS.
					</label>
					<label class="radio-inline">
						<input type="radio" name="title" value="TS."> TS.
					</label>
					<label class="radio-inline">
						<input type="radio" name="title" value="BSCKI."> BSCKI.
					</label>
					<label class="radio-inline">
						<input type="radio" name="title" value="BSCKII."> BSCKII.
					</label>
					<label class="radio-inline">
						<input type="radio" name="title" value="BS."> BS.
					</label>
					<div class="title-other-option">
						<label class="radio-inline" for="title_other">
							<input type="radio" name="title" value="other" id="title_other"> Khác. Vui lòng điền thông tin:
						</label>
						<input type="text" name="titleOther" id="titleOther" class="other-input" aria-label="Chức danh khác" disabled>
					</div>
				</div>
			</div>

			<div class="form-group">
				<label for="fullname">Họ và tên <sup>*</sup></label>
				<input type="text" class="form-control" id="fullname" name="fullname" required>
			</div>

			<div class="form-group">
				<label for="affiliation">Đơn vị công tác <sup>*</sup></label>
				<input type="text" class="form-control" id="affiliation" name="affiliation" required>
			</div>

			<div class="form-group">
				<label for="position">Chức vụ</label>
				<input type="text" class="form-control" id="position" name="position">
			</div>

			<div class="form-group">
				<label>Ngày tháng năm sinh <sup>*</sup></label>
				<div class="date-group">
					<select name="day" class="form-control" required>
						<option value="">Ngày</option>
						@for ($i = 1; $i <= 31; $i++)
							<option value="{{ $i }}">{{ $i }}</option>
						@endfor
					</select>
					<select name="month" class="form-control" required>
						<option value="">Tháng</option>
						@for ($i = 1; $i <= 12; $i++)
							<option value="{{ $i }}">{{ $i }}</option>
						@endfor
					</select>
					<select name="year" class="form-control" required>
						<option value="">Năm</option>
						@for ($i = date('Y') - 100; $i <= date('Y') - 18; $i++)
							<option value="{{ $i }}">{{ $i }}</option>
						@endfor
					</select>
				</div>
			</div>

			<div class="form-group">
				<label for="phone">Số điện thoại <sup>*</sup></label>
				<input type="tel" class="form-control" id="phone" name="phone" required>
			</div>

			<div class="form-group">
				<label for="email">Địa chỉ email <sup>*</sup></label>
				<input type="email" class="form-control" id="email" name="email" required>
			</div>

			<div class="form-group">
				<label for="degree_file">Bằng cấp <sup>*</sup> (Phục vụ việc cấp CME)</label>

				<div class="degree-file-picker">
					<input type="file" id="degree_file" name="degree_file" accept=".pdf,.jpg,.jpeg,.png" required>
					<label for="degree_file" class="degree-file-button">Chọn tệp</label>
					<span id="degree_file_name" aria-live="polite">Chưa chọn tệp</span>
				</div>
			</div>
		</div>

		<!-- Ăn kiêng -->
		<div class="form-section">
			<h3>Ăn kiêng</h3>
			<div class="radio-group">
				<label class="radio-inline">
					<input type="radio" name="dietary" value="Không có" required> Không có
				</label>
				<label class="radio-inline">
					<input type="radio" name="dietary" value="Ăn chay"> Ăn chay
				</label>
				<div class="title-other-option">
					<label class="radio-inline" for="dietary_other">
						<input type="radio" name="dietary" value="other" id="dietary_other"> Khác. Vui lòng điền thông tin:
					</label>
					<input type="text" name="dietaryOther" id="dietaryOther" class="other-input" aria-label="Chế độ ăn khác" disabled>
				</div>
			</div>
		</div>
		<!-- Phí đăng ký từ ngày 21/3/2027 -->
		<div class="form-section" id="fee_section_early">
			<h3>ĐẠI BIỂU TRONG NƯỚC - Phí đăng ký tham dự: từ ngày 21/3/2027 đến hội nghị</h3>
			<table class="fee-table">
				<thead>
					<tr>
						<th style="width: 50%;">Phí tham dự</th>
						<th style="width: 30%;">Giá</th>
						<th style="width: 20%;">Chọn</th>
					</tr>
				</thead>
				<tbody>
                    @foreach ($fees as $slug => $fee)
                      <tr>
                        <td><label for="fee-{{ $slug }}">{{ $fee['label_vi'] }}</label></td>
                        <td>VND {{ number_format($fee['amount'], 0, ',', '.') }}</td>
                        <td><input id="fee-{{ $slug }}" type="radio" name="conference_checklist_item" value="{{ $slug }}" data-fee-amount="{{ $fee['amount'] }}" required></td>
                      </tr>
                    @endforeach
                    <tr>
                        <td>Gala Dinner</td>
						<td>VND {{ number_format($galadinnerFee, 0, ',', '.') }}</td>
						<td>
							<input type="checkbox" name="galadinner_fee" value="1" data-fee-amount="{{ $galadinnerFee }}" data-fee-type="early">
						</td>
					</tr>
					<tr>
						<td colspan="2"><strong>Tổng cộng</strong></td>
						<td><strong id="total_early">VND 0</strong></td>
					</tr>
				</tbody>
			</table>
			<div class="note-box">
				<p>Phí đăng ký tham dự đã bao gồm: Tài liệu hội nghị, trà và cà phê trong giờ nghỉ giải lao, bữa trưa cơm hộp tại hội nghị</p>
				<p><strong>Chú ý:</strong> Xác nhận đăng ký sẽ được gửi đến Đại biểu sau khi Ban tổ chức nhận được khoản thanh toán đầy đủ. Tuy nhiên, những hồ sơ đăng ký không có đủ giấy tờ liên quan hoặc không thanh toán đầy đủ phí đăng ký trước thời hạn quy định sẽ được chuyển đổi thành đăng ký tại chỗ bởi Ban Thư ký Hội nghị</p>
			</div>
		</div>

		<!-- Phương thức thanh toán -->
		<div class="form-section">
			<h3>PHƯƠNG THỨC THANH TOÁN</h3>
			<div class="form-group">
				<label class="radio-inline">
					<input type="radio" name="payment_method" value="onepay" required>
					<span>Thanh toán online (thanh toán bằng thẻ Visa, MasterCard, JCB, American Express)
						<small class="payment-fee-note">({{ config('registration.online_transaction_fee_percent') }}% phí giao dịch)</small>
					</span>
				</label>
			</div>
			<div class="form-group">
				<label class="radio-inline">
					<input type="radio" name="payment_method" value="bank-transfer">
					Chuyển khoản ngân hàng (Mọi chi phí ngân hàng sẽ do người chuyển chi trả)
				</label>
				@include('pages.registration.partials.bank-transfer-note')
			</div>
		</div>

		<input type="hidden" name="category" value="LOCAL REGISTRATION">
		<input type="hidden" name="country" value="VN">
		<input type="hidden" name="total_amount" id="total_amount" value="0">

		@if($recaptchaSiteKey)
		<div class="form-group">
			<div class="g-recaptcha" id="registration-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
			@error('g-recaptcha-response')
				<span class="text-danger" style="display: block; margin-top: 8px;">{{ $message }}</span>
			@enderror
		</div>
		@endif

		<button type="submit" class="submit-button">SUBMIT</button>
	</form>
	@endif
</div>

<script>
const form = document.getElementById('payment-registration');
if (form) {
  form.addEventListener('change', () => {
    for (const field of ['title', 'dietary']) {
      const input = form.elements[field + 'Other'];
      input.disabled = form.elements[field].value !== 'other';
      input.required = !input.disabled;
    }
    document.getElementById('degree_file_name').textContent = form.elements.degree_file.files[0]?.name || 'Chưa chọn tệp';
    let subtotal = 0;
    for (const item of form.querySelectorAll('[data-fee-amount]:checked')) subtotal += Number(item.dataset.feeAmount);
    for (const method of form.querySelectorAll('[name="payment_method"]')) {
      method.required = subtotal > 0;
      method.disabled = subtotal === 0;
      if (method.disabled) method.checked = false;
    }
    const percent = form.elements.payment_method.value === 'onepay' ? @js(config('registration.online_transaction_fee_percent')) : 0;
    const total = subtotal + Math.round(subtotal * percent / 100);
    document.getElementById('total_amount').value = total;
    document.getElementById('total_early').textContent = 'VND ' + total.toLocaleString('vi-VN');
  });
}
</script>
@endsection
