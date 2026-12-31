    </main>
  </div>
</div>
<script>
(function() {
  const sb = document.getElementById('admSidebar');
  const openBtn = document.getElementById('admOpenSidebar');
  const closeBtn = document.getElementById('admCloseSidebar');
  if (openBtn && sb) openBtn.addEventListener('click', () => sb.classList.toggle('open'));
  if (closeBtn && sb) closeBtn.addEventListener('click', () => sb.classList.remove('open'));
})();
</script>
</body>
</html>
