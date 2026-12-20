<aside class="account-settings-sidebar">
  <div class="account-settings-identity">
    <img class="account-settings-avatar" src="<?= accountEscape(profilePhotoUrl($learner)) ?>" width="104" height="104" alt="">
    <p><?= accountEscape($learner['name']) ?></p>
  </div>

  <nav class="account-settings-nav" aria-label="Account navigation">
    <a href="profile.php"<?= $pageTitle === 'Edit Profile' ? ' aria-current="page"' : '' ?>>Edit Profile</a>
    <a href="account.php"<?= $pageTitle === 'Account Settings' ? ' aria-current="page"' : '' ?>>Account Settings</a>
  </nav>
</aside>
