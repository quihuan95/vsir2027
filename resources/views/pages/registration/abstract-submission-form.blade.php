@extends('layout.index')
@section('title', 'Abstract Submission')
@section('heading', $isInternational ? 'Submit an abstract' : 'Nộp báo cáo tóm tắt')
@section('subtitle', $isInternational ? 'Nộp báo cáo tóm tắt' : 'Submit an abstract')
@section('content')
<nav class="language-nav" aria-label="Language">
  <a aria-current="{{ ($isInternational) ? 'false' : 'page' }}" href="{{ route('registration.abstract-submission') }}">Tiếng Việt</a> <a aria-current="{{ ($isInternational) ? 'page' : 'false' }}" href="{{ route('registration.abstract-submission.international') }}">English</a>
</nav>
@if($errors->any())
    <div style="background-color: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
        <strong>{{ $isInternational ? 'Please check the following errors:' : 'Vui lòng kiểm tra lại các lỗi sau:' }}</strong>
        <ul style="margin: 10px 0 0 20px;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('registration.abstract-submission.submit') }}" id="abstract-submission-form"
    class="form-horizontal content-panel" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="scope" value="{{ $scope }}">
    <div class="form-group">
        <label>{{ $isInternational ? 'Abstract Category:' : 'Chủ đề:' }} <sup class="require">*</sup></label>
        <div class="category-list">
            <div class="category-item">
                <input type="radio" name="abstract_category" value="IR: Interventional Radiology" id="topic1" required>
                <label for="topic1">IR: Interventional Radiology</label>
            </div>
            <div class="category-item">
                <input type="radio" name="abstract_category" value="IO: Interventional Oncology" id="topic2">
                <label for="topic2" >IO: Interventional Oncology</label>
            </div>
            <div class="category-item">
                <input type="radio" name="abstract_category" value="INR: Interventional Neuroradiology" id="topic3">
                <label for="topic3" >INR: Interventional Neuroradiology</label>
            </div>
            <div class="category-item">
                <input type="radio" name="abstract_category" value="Others" id="topic4">
                <label for="topic4" >Others</label>
            </div>
        </div>
        <div id="topicOther" style="margin-top: 10px; display: none;">
            <input type="text" name="topic_other" placeholder="{{ $isInternational ? 'Please specify' : 'Vui lòng điền thông tin' }}" class="form-control">
        </div>
    </div>

    @if(!$isInternational)
    <div style="margin-top: 30px; margin-bottom: 20px;">
        <h3>Thông tin chung</h3>
    </div>
    @endif

    <div class="form-group">
        <label>{{ $isInternational ? 'TITLE' : 'Chức Danh' }} <sup class="require">*</sup></label>
        <div class="radio-list">
            @if($isInternational)
                <label class="radio-inline">
                    <input type="radio" name="title" value="Prof." id="title1" required>
                    <strong>Prof.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="Dr." id="title2">
                    <strong>Dr.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="MSc." id="title3">
                    <strong>MSc.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="BSc." id="title4">
                    <strong>BSc.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="Mr." id="title5">
                    <strong>Mr.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="Ms." id="title6">
                    <strong>Ms.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="other" id="title7">
                    <strong>Other.</strong>
                </label>
            @else
                <label class="radio-inline">
                    <input type="radio" name="title" value="GS.TS." id="title1" required>
                    <strong>GS.TS.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="PGS.TS." id="title2">
                    <strong>PGS.TS.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="TS." id="title3">
                    <strong>TS.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="BSCKI." id="title4">
                    <strong>BSCKI.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="BSCKII." id="title5">
                    <strong>BSCKII.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="BS." id="title6">
                    <strong>BS.</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="title" value="other" id="title7">
                    <strong>Khác.</strong>
                </label>
            @endif
        </div>
        <div id="titleOther" style="margin-top: 10px; display: none;">
            <input type="text" name="titleOther" placeholder="{{ $isInternational ? 'Please specify' : 'Vui lòng điền thông tin' }}" class="form-control">
        </div>
    </div>

    <div class="form-group">
        <label for="fullname">{{ $isInternational ? 'FULL NAME' : 'Họ và tên' }} <sup class="require">*</sup></label>
        <input type="text" class="form-control" id="fullname" name="fullname" required>
    </div>

    <div class="form-group">
        <label for="affiliation">{{ $isInternational ? 'AFFILIATION' : 'Đơn vị công tác' }} <sup class="require">*</sup></label>
        <input type="text" class="form-control" id="affiliation" name="affiliation" required>
    </div>

    <div class="form-group">
        <label for="position">{{ $isInternational ? 'POSITION' : 'Chức vụ' }}</label>
        <input type="text" class="form-control" id="position" name="position">
    </div>

    @if(!$isInternational)
    <div class="form-group">
        <label for="birthdate">Ngày tháng năm sinh <sup class="require">*</sup></label>
        <input type="date" class="form-control" id="birthdate" name="birthdate" required>
    </div>

    <div class="form-group">
        <label for="citizen_id">Số Căn cước công dân <sup class="require">*</sup></label>
        <input type="text" class="form-control" id="citizen_id" name="citizen_id" required>
    </div>
    @else
    <div class="form-group">
        <label for="country">{{ $isInternational ? 'COUNTRY/REGION' : 'Quốc gia/Vùng' }} <sup class="require">*</sup></label>
        <input type="text" class="form-control" id="country" name="country" required>
    </div>
    @endif

    <div class="form-group">
        <label for="phone">{{ $isInternational ? 'MOBILE NUMBER' : 'Số điện thoại' }}@if(!$isInternational) <sup class="require">*</sup>@endif</label>
        <input type="text" class="form-control" id="phone" name="phone" @if(!$isInternational) required @endif>
    </div>

    <div class="form-group">
        <label for="email">{{ $isInternational ? 'EMAIL' : 'Địa chỉ email' }} <sup class="require">*</sup></label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>

    <div class="form-group">
        <label for="abstract_file">{{ $isInternational ? 'ABSTRACT SUBMISSION' : 'Bài báo cáo tóm tắt' }} <sup class="require">*</sup>@if($isInternational) <small>(Attached File)</small>@endif</label>
        <div class="custom-file-upload">
            <input type="file" class="form-control" id="abstract_file" name="abstract_file" required>
        </div>
    </div>

    <div class="form-group">
        <label for="headshot_file">
            {{ $isInternational ? 'HEADSHOT' : 'Ảnh chân dung (Headshot)' }}
            <small>(JPG, JPEG, PNG · {{ config('abstract.upload.max_kb') / 1024 }} MB)</small>
        </label>
        <div class="custom-file-upload">
            <input type="file" class="form-control" id="headshot_file" name="headshot_file"
                   accept=".jpg,.jpeg,.png">
        </div>
    </div>

    @if(!$isInternational)
    <div class="form-group">
        <label for="degree_file">Bằng cấp <sup class="require">*</sup> <small>(Phục vụ việc cấp CME)</small></label>
        <div class="custom-file-upload">
            <input type="file" class="form-control" id="degree_file" name="degree_file" required>
        </div>
    </div>
    @endif

    <div class="form-group">
        <label>{{ $isInternational ? 'SPECIAL DIETARY REQUIREMENT' : 'Ăn kiêng:' }}</label>
        <div class="radio-list">
            @if($isInternational)
                <label class="radio-inline">
                    <input type="radio" name="dietary" value="None" id="dietary1">
                    <strong>None</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="dietary" value="Halal" id="dietary2">
                    <strong>Halal</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="dietary" value="Vegetarian" id="dietary3">
                    <strong>Vegetarian</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="dietary" value="other" id="dietary4">
                    <strong>Other.</strong>
                </label>
            @else
                <label class="radio-inline">
                    <input type="radio" name="dietary" value="Không có" id="dietary1">
                    <strong>Không có</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="dietary" value="Ăn chay" id="dietary2">
                    <strong>Ăn chay</strong>
                </label>
                <label class="radio-inline">
                    <input type="radio" name="dietary" value="other" id="dietary3">
                    <strong>Khác.</strong>
                </label>
            @endif
        </div>
        <div id="dietaryOther" style="margin-top: 10px; display: none;">
            <input type="text" name="dietaryOther" placeholder="{{ $isInternational ? 'Please specify' : 'Vui lòng điền thông tin' }}" class="form-control">
        </div>
    </div>

    @if ($recaptchaSiteKey)
      <script src="https://www.google.com/recaptcha/api.js" async defer></script>
      <div class="g-recaptcha" data-sitekey="{{ $recaptchaSiteKey }}"></div>
    @endif
    <button id="registration_button" type="submit" class="btn btn-primary">
        {{ $isInternational ? 'SUBMIT' : 'GỬI' }}
    </button>
</form>

<script>
    // Handle title "Other" or "Khác" option
    document.querySelectorAll('input[name="title"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const titleOtherDiv = document.getElementById('titleOther');
            if (this.value === 'other') {
                titleOtherDiv.style.display = 'block';
                const input = titleOtherDiv.querySelector('input');
                if (input) input.required = true;
            } else {
                titleOtherDiv.style.display = 'none';
                const input = titleOtherDiv.querySelector('input');
                if (input) input.required = false;
            }
        });
    });

    // Handle dietary "Other" or "Khác" option
    document.querySelectorAll('input[name="dietary"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const dietaryOtherDiv = document.getElementById('dietaryOther');
            if (dietaryOtherDiv) {
                if ((this.value === 'other') && this.checked) {
                    dietaryOtherDiv.style.display = 'block';
                    const input = dietaryOtherDiv.querySelector('input');
                    if (input) input.required = true;
                } else {
                    dietaryOtherDiv.style.display = 'none';
                    const input = dietaryOtherDiv.querySelector('input');
                    if (input) input.required = false;
                }
            }
        });
    });

    // Handle topic "Others" option
    document.querySelectorAll('input[name="abstract_category"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const topicOtherDiv = document.getElementById('topicOther');
            if (topicOtherDiv) {
                if (this.value === 'Others' && this.checked) {
                    topicOtherDiv.style.display = 'block';
                    const input = topicOtherDiv.querySelector('input');
                    if (input) input.required = true;
                } else {
                    topicOtherDiv.style.display = 'none';
                    const input = topicOtherDiv.querySelector('input');
                    if (input) input.required = false;
                }
            }
        });
    });
</script>
@endsection
