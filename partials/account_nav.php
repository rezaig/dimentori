<aside class="account-settings-sidebar">
  <div class="account-settings-identity">
    <img class="account-settings-avatar" src="<?= accountEscape(profilePhotoUrl($learner)) ?>" width="104" height="104" alt="">
    <p><?= accountEscape($learner['name']) ?></p>
  </div>

  <nav class="account-settings-nav" aria-label="Profile settings">
    <a href="my_profile.php"<?= $pageTitle === 'Profile' ? ' aria-current="page"' : '' ?>>Profile</a>
    <a href="my_account.php"<?= $pageTitle === 'Account' ? ' aria-current="page"' : '' ?>>Account</a>
  </nav>
</aside>
