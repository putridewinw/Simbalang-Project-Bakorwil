document.getElementById('tglPw').addEventListener('click', function () {
  const i = document.getElementById('password'); const t = i.type === 'password';
  i.type = t ? 'text' : 'password'; this.textContent = t ? 'Sembunyikan' : 'Tampilkan';
});
document.getElementById('lupa').addEventListener('click', function (e) {
  e.preventDefault(); document.getElementById('lupaInfo').hidden = false;
});
