@if(session('success'))<div class="auth-status" role="status">{{ session('success') }}</div>@endif
@if(session('error'))<div class="auth-status" role="alert">{{ session('error') }}</div>@endif
@if($errors->any())<div class="auth-status" role="alert"><strong>Please correct the following:</strong><ul class="form-error">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
