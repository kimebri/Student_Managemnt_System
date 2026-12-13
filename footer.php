<footer>&copy; <?= date('Y') ?> Student Management System</footer>

<script>
// Adds a "show / hide password" eye button to every password box
document.querySelectorAll('input[type=password]').forEach(function (input) {
  var wrap = document.createElement('div');
  wrap.className = 'password-wrap';

  // move spacing classes (mb-3 etc.) from the input to the wrapper
  input.className.split(' ').forEach(function (c) {
    if (/^m[bt]-/.test(c)) { wrap.classList.add(c); input.classList.remove(c); }
  });

  input.parentNode.insertBefore(wrap, input);
  wrap.appendChild(input);

  var btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'toggle-pw';
  btn.setAttribute('aria-label', 'Show or hide password');
  btn.innerHTML = '<i class="bi bi-eye"></i>';
  wrap.appendChild(btn);

  btn.addEventListener('click', function () {
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
  });
});
</script>
</body>
</html>