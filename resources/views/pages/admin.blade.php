@extends('layouts.app')

@section('content')
<div style="min-height:80vh; display:flex; align-items:center; justify-content:center; padding:40px">
    <div style="background:#18181b; border:1px solid #27272a; border-radius:24px; padding:40px; width:100%; max-width:400px; text-align:center">
        <img src="/logo.png" style="width:80px; height:80px; border-radius:9999px; margin:0 auto 20px auto; display:block; border:2px solid #dc2626">
        <h1 class="bebas" style="font-size:32px; letter-spacing:2px">ADMIN LOGIN</h1>
        <p style="color:#71717a; font-size:12px; margin-top:8px; margin-bottom:32px">SIXCARWASH - MEISAFA NDRURU<br>251011701164</p>
        
        <div style="text-align:left">
            <label style="font-size:11px; letter-spacing:1px; font-weight:bold; color:#a1a1aa">USERNAME</label>
            <input type="text" value="meisafa" style="width:100%; background:#000; border:1px solid #27272a; border-radius:9999px; padding:12px 16px; color:white; margin-top:8px; margin-bottom:16px">
            
            <label style="font-size:11px; letter-spacing:1px; font-weight:bold; color:#a1a1aa">PASSWORD</label>
            <input type="password" value="********" style="width:100%; background:#000; border:1px solid #27272a; border-radius:9999px; padding:12px 16px; color:white; margin-top:8px; margin-bottom:24px">
        </div>
        
        <a href="/" style="display:block; background:#dc2626; color:white; padding:12px; border-radius:9999px; text-decoration:none; font-weight:bold; letter-spacing:1px">LOGIN</a>
        
        <p style="font-size:10px; color:#52525b; margin-top:24px">Klik LOGIN</p>
    </div>
</div>
@endsection