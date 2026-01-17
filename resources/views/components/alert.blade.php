@if(session('success'))
<div style="background: #d4edda; padding: 10px; margin: 10px 0; border: 1px solid #c3e6cb;">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div style="background: #f8d7da; padding: 10px; margin: 10px 0; border: 1px solid #f5c6cb;">
    {{ session('error') }}
</div>
@endif
