<h2>{{ $english ? 'Registration fees' : 'Phí đăng ký tham dự' }}</h2>
<div class="table-responsive">
  <table class="fee-table">
    <thead>
      <tr>
        <th scope="col">{{ $english ? 'Category (VND)' : 'Thành phần (VNĐ)' }}</th>
        <th scope="col">{{ $english ? 'Before 31 March 2027' : 'Trước ngày 31/03/2027' }}</th>
        <th scope="col">{{ $english ? 'From 1 April 2027 and on-site' : 'Từ ngày 01/04/2027 đến ngày hội nghị diễn ra' }}</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <th scope="row">{{ $english ? 'Physician (VSIR member)' : 'Bác sĩ (thành viên VSIR)' }}</th>
        <td>1.500.000</td><td>2.500.000</td>
      </tr>
      <tr>
        <th scope="row">{{ $english ? 'Physician (non-member)' : 'Bác sĩ (không phải thành viên VSIR)' }}</th>
        <td>2.000.000</td><td>3.000.000</td>
      </tr>
      <tr>
        <th scope="row">{{ $english ? 'Other medical staff' : 'Nhân viên hỗ trợ y tế (kỹ thuật viên, điều dưỡng)' }}</th>
        <td>1.000.000</td><td>1.500.000</td>
      </tr>
      <tr>
        <th scope="row">{{ $english ? 'Oral and poster presenters' : 'Báo cáo viên Oral và Poster' }}</th>
        <td colspan="2">{{ $english ? 'Free' : 'Miễn phí' }}</td>
      </tr>
      <tr>
        <th scope="row">Gala Dinner</th>
        <td colspan="2">1.000.000</td>
      </tr>
    </tbody>
  </table>
</div>
@if($english)
  <p>Registration includes congress materials, tea and coffee during breaks, a boxed lunch and CME credits in accordance with regulations.</p>
  <h3>Confirmation and receipts</h3>
  <p>The Organizing Committee will confirm your registration after receiving full payment. The Congress Secretariat will convert registrations to on-site registration if required documents or full payment are missing at the deadline.</p>
  <p>Your invitation and electronic receipt will accompany your confirmation email. The electronic receipt is the only form of receipt issued.</p>
  <h3>Cancellations and refunds</h3>
  <p>Send cancellation notices and refund requests to <a href="mailto:info@vsir.vn">info@vsir.vn</a> by 10 April 2027. The Organizing Committee will decline requests received after this date.</p>
  <p>The attendee, paying organization or credit card holder must submit the request. Credit card payments will be refunded to the original card. For wire transfers, the cancelling party bears all associated fees.</p>
@else
  <p>Phí đăng ký bao gồm tài liệu hội nghị, trà và cà phê trong giờ giải lao, bữa trưa cơm hộp tại hội nghị và cấp CME theo quy định.</p>
  <h3>Xác nhận đăng ký và biên lai</h3>
  <p>Ban tổ chức sẽ gửi xác nhận đăng ký sau khi nhận đủ khoản thanh toán. Nếu hồ sơ thiếu giấy tờ liên quan hoặc đại biểu chưa thanh toán đủ phí trước thời hạn quy định, Ban Thư ký Hội nghị sẽ chuyển hồ sơ sang đăng ký tại chỗ.</p>
  <p>Thư mời và biên lai điện tử sẽ được gửi cùng email xác nhận đăng ký. Biên lai điện tử là hình thức biên lai duy nhất.</p>
  <h3>Hủy đăng ký và hoàn phí</h3>
  <p>Vui lòng gửi thông báo hủy đăng ký và yêu cầu hoàn phí bằng văn bản đến <a href="mailto:info@vsir.vn">info@vsir.vn</a> chậm nhất ngày 10/04/2027. Ban tổ chức chỉ tiếp nhận và xử lý yêu cầu đến hết ngày này.</p>
  <p>Người tham dự, tổ chức thanh toán hoặc chủ thẻ tín dụng phải thực hiện yêu cầu hoàn phí. Nếu thanh toán bằng thẻ tín dụng, khoản hoàn phí sẽ được chuyển lại vào đúng thẻ đã dùng để thanh toán. Nếu hoàn phí bằng chuyển tiền điện tín, bên hủy đăng ký chịu toàn bộ chi phí liên quan.</p>
@endif
