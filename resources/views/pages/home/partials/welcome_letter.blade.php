  <!-- Welcome Letter Section Begin -->
  <section class="welcome-letter-section spad" x-data="{ lang: 'vi' }">
    <div class="container">
      <div class="row align-items-start">
        <div class="col-lg-4 wl-pic-col">
          <div class="wl-pic">
            <img src="{{ asset('images/vsir-2027/vu-dang-luu.jpg') }}" alt="PGS.TS. Vũ Đăng Lưu">
          </div>
          <div class="wl-profile">
            <div x-show="lang === 'vi'" x-cloak>
              <h5 class="wl-profile-name">PGS.TS. VŨ ĐĂNG LƯU</h5>
              <p class="wl-profile-role">Trưởng Ban tổ chức · Chủ tịch VSIR</p>
            </div>
            <div x-show="lang === 'en'" x-cloak>
              <h5 class="wl-profile-name">ASSOC. PROF. DR. VU DANG LUU</h5>
              <p class="wl-profile-role">Organizing Committee Chairman · Chairman of VSIR</p>
            </div>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="wl-text">
            <div class="about-section-title">
              <h2 class="main">LỜI CHÀO MỪNG</h2>
              <div class="sub">WELCOME MESSAGE</div>
            </div>
            <div class="switch-language">
              <button @click="lang = 'vi'" :class="{ 'active': lang === 'vi' }" class="button-vietnam" type="button">Tiếng Việt</button>
              <button @click="lang = 'en'" :class="{ 'active': lang === 'en' }" class="button-english" type="button">English</button>
            </div>
            <div x-show="lang === 'vi'" x-cloak class="text-justify">
              <p class="f-para"><strong>Kính gửi Quý Đại biểu tham dự,</strong></p>
              <p class="f-para">Chi Hội Điện quang Can thiệp Việt Nam (VSIR), thuộc Hội Điện quang và Y học hạt nhân Việt Nam (VSRNM), xin trân trọng gửi lời chào mừng nồng nhiệt đến Quý Đại biểu
                tham dự <strong>Hội nghị Khoa học Điện quang Can thiệp Việt Nam lần thứ 14 (VSIR 2027)</strong>.</p>
              <p class="f-para">Hội nghị này là dịp để các chuyên gia, bác sĩ, nhà khoa học và đồng nghiệp trong lĩnh vực Điện quang Can thiệp trên cả nước cùng gặp gỡ, chia sẻ kinh nghiệm, cập
                nhật kiến thức, cũng như thảo luận về những tiến bộ mới nhất trong chuyên ngành. Chúng tôi tin rằng sự góp mặt của Quý vị sẽ đóng vai trò quan trọng trong việc tạo
                nên một diễn đàn khoa học chất lượng và giàu giá trị thực tiễn.</p>
              <p class="f-para">VSIR xin chân thành cảm ơn sự quan tâm, đồng hành và ủng hộ của Quý vị. Kính chúc Quý Đại biểu có những trải nghiệm ý nghĩa, nhiều kết nối chuyên môn và một kỳ hội
                nghị thành công tốt đẹp.</p>
              <p class="f-para"><strong>Trân trọng,</strong></p>
              <p class="f-para"><strong>Chi Hội Điện quang Can thiệp Việt Nam (VSIR)</strong></p>
            </div>
            <div x-show="lang === 'en'" x-cloak>
              <p class="f-para"><strong>Dear Esteemed Participants,</strong></p>
              <p class="f-para">The Vietnam Society of Interventional Radiology (VSIR), under the Vietnam Society of Radiology and Nuclear Medicine (VSRNM), extends a warm welcome to all
                participants attending the <strong>14th National Scientific Conference on Interventional Radiology of Vietnam (VSIR 2027)</strong>.</p>
              <p class="f-para">This conference provides an opportunity for experts, physicians, scientists, and colleagues in the field of Interventional Radiology across the country to meet,
                share experiences, update their knowledge, and discuss the latest advances in the specialty. We believe that your presence will play an important role in creating a
                high-quality scientific forum with great practical value.</p>
              <p class="f-para">VSIR sincerely thanks you for your interest, companionship, and support. We wish all participants meaningful experiences, valuable professional connections, and a
                successful conference.</p>
              <p class="f-para"><strong>Best regards,</strong></p>
              <p class="f-para"><strong>VSIR - Vietnam Society of Interventional Radiology</strong></p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- Welcome Letter Section End -->
