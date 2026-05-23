    </div>
  </div>
</div>

<script>
function toggleSidebar() {
  const sidebar = document.getElementById('sidebar');
  const overlay = document.getElementById('sidebarOverlay');
  sidebar.classList.toggle('-translate-x-full');
  sidebar.classList.toggle('sidebar-open');
  if (overlay) overlay.classList.toggle('hidden');
}

// Auto-dismiss flash
setTimeout(() => {
  const flash = document.getElementById('flashMsg');
  if (flash) flash.remove();
}, 5000);
</script>

</body>
</html>
