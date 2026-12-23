@props([
    'layout' => 'default',
])

@if ($layout === 'banner')
  <div {{ $attributes->class(['contact-info', 'contact-info--banner']) }}>
    <div x-show="lang === 'vi'" x-cloak>
      <p class="contact-info-intro">Vui lòng liên hệ với chúng tôi theo thông tin:</p>
      <p class="contact-info-name">Ms. Quỳnh Anh (Alex Le)</p>
      <div class="contact-info-rows">
        <a href="tel:+84819697889" class="contact-info-row">
          <span class="contact-info-icon"><i class="fa fa-phone"></i></span>
          <span class="contact-info-row-text">
            <small>Số điện thoại</small>
            +84 819 697 889
          </span>
        </a>
        <a href="mailto:info@vsir.vn" class="contact-info-row">
          <span class="contact-info-icon"><i class="fa fa-envelope"></i></span>
          <span class="contact-info-row-text">
            <small>Email</small>
            info@vsir.vn
          </span>
        </a>
      </div>
    </div>
    <div x-show="lang === 'en'" x-cloak>
      <p class="contact-info-intro">For any feedback, please send it to:</p>
      <p class="contact-info-name">Ms. Quỳnh Anh (Alex Le)</p>
      <div class="contact-info-rows">
        <a href="tel:+84819697889" class="contact-info-row">
          <span class="contact-info-icon"><i class="fa fa-phone"></i></span>
          <span class="contact-info-row-text">
            <small>Phone</small>
            +84 819 697 889
          </span>
        </a>
        <a href="mailto:info@vsir.vn" class="contact-info-row">
          <span class="contact-info-icon"><i class="fa fa-envelope"></i></span>
          <span class="contact-info-row-text">
            <small>Email</small>
            info@vsir.vn
          </span>
        </a>
      </div>
    </div>
  </div>
@else
  <div {{ $attributes->class(['contact-info']) }}>
    <div x-show="lang === 'vi'" x-cloak>
      <p class="contact-info-intro">Vui lòng liên hệ với chúng tôi theo thông tin:</p>
      <p class="contact-info-name">Ms. Quỳnh Anh (Alex Le)</p>
      <ul class="contact-info-list">
        <li>
          <span>Số điện thoại:</span>
          <a href="tel:+84819697889">+84 819 697 889</a>
        </li>
        <li>
          <span>Email:</span>
          <a href="mailto:info@vsir.vn">info@vsir.vn</a>
        </li>
      </ul>
    </div>
    <div x-show="lang === 'en'" x-cloak>
      <p class="contact-info-intro">For any feedback, please send it to:</p>
      <p class="contact-info-name">Ms. Quỳnh Anh (Alex Le)</p>
      <ul class="contact-info-list">
        <li>
          <span>Phone:</span>
          <a href="tel:+84819697889">+84 819 697 889</a>
        </li>
        <li>
          <span>Email:</span>
          <a href="mailto:info@vsir.vn">info@vsir.vn</a>
        </li>
      </ul>
    </div>
  </div>
@endif
