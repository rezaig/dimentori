<aside class="account-settings-sidebar">
  <div class="account-settings-identity">
    <img class="account-settings-avatar" src="<?= accountEscape(profilePhotoUrl($learner)) ?>" width="104" height="104" alt="">
    <p><?= accountEscape($learner['name']) ?></p>
  </div>

  <nav class="account-settings-nav" aria-label="Account navigation">
    <a href="profile.php"<?= $pageTitle === 'Edit profile' ? ' aria-current="page"' : '' ?>>Edit profile</a>
    <a href="account.php"<?= $pageTitle === 'Account settings' ? ' aria-current="page"' : '' ?>>Account settings</a>
  </nav>
</aside>
