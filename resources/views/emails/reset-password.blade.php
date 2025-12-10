@component('mail::message')
# Reset Your Password

Click the button below to reset your password:

@component('mail::button', ['url' => url('/reset-password/'.$token)])
Reset Password
@endcomponent

If you did not request this, please ignore this email.

Thanks,<br>
{{ config('app.name') }}
@endcomponent
