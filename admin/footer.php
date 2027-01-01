  </main>
  <?php if (!empty($_SESSION['admin'])): ?>
    <dialog class="admin-panel logout-dialog" id="logout-dialog" aria-labelledby="logout-title" aria-describedby="logout-message">
      <h2 class="h5" id="logout-title">Confirm logout</h2>
      <p id="logout-message">Are you sure you want to log out?</p>
      <form method="post" action="login.php" class="d-flex flex-wrap gap-2">
        <?php tokenField(); ?>
        <button class="btn btn-outline-light" type="submit" formmethod="dialog" autofocus>Cancel</button>
        <button class="btn admin-primary" type="submit" name="logout" value="1">Logout</button>
      </form>
    </dialog>
    <script>
      document.getElementById('logout-trigger').addEventListener('click', () => {
        document.getElementById('logout-dialog').showModal();
      });
    </script>
  <?php endif; ?>
  <dialog class="admin-panel delete-dialog" id="delete-dialog" aria-labelledby="delete-dialog-title" aria-describedby="delete-dialog-message">
    <h2 class="h5" id="delete-dialog-title">Confirm deletion</h2>
    <p id="delete-dialog-message"></p>
    <form method="dialog">
      <div id="delete-dialog-field" class="mb-3" hidden>
        <label for="delete-dialog-confirmation">Type <strong>delete</strong> to confirm.</label>
        <input class="form-control mt-2" id="delete-dialog-confirmation" type="text"
          pattern="delete" autocomplete="off" autocapitalize="off" spellcheck="false" disabled>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-light" value="cancel" formnovalidate autofocus>Cancel</button>
        <button class="btn btn-outline-danger" value="confirm">Confirm deletion</button>
      </div>
    </form>
  </dialog>
  <script src="delete_confirmation.js"></script>
  <script src="tag_select.js"></script>
</body>
</html>
