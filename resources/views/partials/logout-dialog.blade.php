<!-- Konfirmasi keluar (native <dialog>: Esc, fokus terkunci, dan latar inert otomatis) -->
<dialog class="confirm-dialog" id="logoutDialog"
  aria-labelledby="logoutTitle" aria-describedby="logoutDesc">
  <!-- Laravel: action="{{ route('logout') }}" dan tambahkan @csrf -->
  <form class="confirm-body" id="logoutForm" method="post" action="{{ route('logout') }}">
    @csrf
    @method('POST')
    <div class="confirm-icon" aria-hidden="true"><i class="bi bi-box-arrow-right"></i></div>
    <h2 class="confirm-title" id="logoutTitle">Keluar dari akun?</h2>
    <p class="confirm-text" id="logoutDesc">Anda perlu masuk lagi untuk mengakses E-Absensi.</p>
    <div class="confirm-actions">
      <button class="btn-outline-soft" type="button" data-dialog-close autofocus>Batal</button>
      <button class="btn-solid" type="submit">Keluar</button>
    </div>
  </form>
</dialog>