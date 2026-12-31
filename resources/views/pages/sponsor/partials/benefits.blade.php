<h2>{{ $english ? 'Benefits by sponsorship level' : 'Quyền lợi chi tiết theo từng hạng' }}</h2>
@if($english)
  <p>Each sponsor receives one exhibition area for product display and promotion. The Organizing Committee will announce the dimensions and location once finalized. Within each tier, sponsors who sign their agreements earlier choose their locations first.</p>
  <p>All sponsors receive an official letter of appreciation after the congress. The exhibition staff listed above may manage the stand and demonstrate products.</p>
@else
  <p>Mỗi nhà tài trợ có một khu vực trưng bày và quảng bá sản phẩm. Ban tổ chức sẽ thông báo kích thước và vị trí khi có thông tin chính thức. Trong cùng một hạng, đơn vị ký thỏa thuận tài trợ trước được chọn vị trí trước.</p>
  <p>Tất cả nhà tài trợ đều nhận thư cảm ơn sau hội nghị. Nhân viên gian hàng theo số lượng trong bảng trên được phụ trách khu vực triển lãm và giới thiệu sản phẩm.</p>
@endif

@foreach($tiers as [$name, $millions, $delegates, $passes, $staff])
  <h3>{{ $name }} · {{ $millions }}{{ $english ? ',000,000 VND' : '.000.000 VNĐ' }}</h3>
  @if($english)
    @if($loop->first)
      <p>Diamond sponsors choose their exhibition locations first and receive one luncheon symposium and one teaching session.</p>
    @elseif($loop->iteration === 2)
      <p>Gold sponsors choose after Diamond sponsors and before all other tiers. They receive either one luncheon symposium or one teaching session.</p>
    @elseif($loop->iteration === 3)
      <p>Silver sponsors choose after Diamond and Gold sponsors and before all other tiers.</p>
    @elseif($loop->iteration === 4)
      <p>Bronze sponsors choose after Diamond, Gold and Silver sponsors and before co-sponsors.</p>
    @endif
    <p>
      The {{ $name }} logo appears on venue banners and in the congress journal.
      @if($loop->iteration <= 3)
        It also appears on the Gala Dinner backdrop.
      @endif
      @if($loop->first)
        Diamond sponsors receive the largest logo in the reserved Diamond position.
      @elseif($loop->last)
        Co-sponsors receive the smallest logo. Their logo or banner appears on the VSIR 2027 website for one year.
      @else
        The logo is smaller than those of higher tiers and larger than those of lower tiers.
      @endif
      @unless($loop->last)
        The logo appears on the VSIR 2027 website for one year.
      @endunless
    </p>
    @if($loop->iteration <= 3)
      <p>One full-page advertisement in the {{ $name }} section of the congress journal and recognition at the Gala Dinner.</p>
    @endif
    <p>
      @unless($loop->last)
        Complimentary registration for {{ $delegates }} delegates includes all congress sessions and the Gala Dinner.
      @endunless
      {{ $passes }} official invitations for company representatives to attend the congress and Gala Dinner. Exhibition staff allowance of {{ $staff }} people.
    </p>
  @else
    @if($loop->first)
      <p>Nhà tài trợ Kim cương được chọn vị trí triển lãm đầu tiên, có một phiên hội thảo trưa và một phiên hội thảo vệ tinh.</p>
    @elseif($loop->iteration === 2)
      <p>Nhà tài trợ Vàng được chọn vị trí sau hạng Kim cương và trước các hạng còn lại, có một phiên hội thảo trưa hoặc một phiên hội thảo vệ tinh.</p>
    @elseif($loop->iteration === 3)
      <p>Nhà tài trợ Bạc được chọn vị trí sau hạng Kim cương, Vàng và trước các hạng còn lại.</p>
    @elseif($loop->iteration === 4)
      <p>Nhà tài trợ Đồng được chọn vị trí sau hạng Kim cương, Vàng, Bạc và trước các đơn vị đồng tài trợ.</p>
    @endif
    <p>
      Logo được in trên phướn treo quanh khu vực hội nghị và tạp chí hội nghị.
      @if($loop->iteration <= 3)
        Logo cũng xuất hiện trên phông nền Gala Dinner.
      @endif
      @if($loop->first)
        Logo có kích thước lớn nhất, tại vị trí dành riêng cho nhà tài trợ Kim cương.
      @elseif($loop->last)
        Logo có kích thước nhỏ nhất trong các hạng tài trợ.
      @else
        Logo nhỏ hơn logo của các hạng cao hơn và lớn hơn logo của các hạng thấp hơn.
      @endif
      Logo được hiển thị trên website hội nghị trong một năm.
    </p>
    @if($loop->iteration <= 3)
      <p>Nhà tài trợ có một trang quảng cáo tại phần dành cho hạng {{ $name }} trong tạp chí hội nghị và được vinh danh trong đêm Gala Dinner.</p>
    @endif
    <p>
      @unless($loop->last)
        {{ $delegates }} đại biểu được miễn phí tham dự hội nghị và Gala Dinner.
      @endunless
      {{ $passes }} vé mời dành cho đại diện hãng tham dự hội nghị và Gala Dinner. Gian hàng có {{ $staff }} nhân viên giới thiệu sản phẩm.
    </p>
  @endif
@endforeach
