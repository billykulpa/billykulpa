<?php /** @var bool $saved */ /** @var array $bad */ /** @var array $franchises */ /** @var array $emails */ /** @var int $latest */ /** @var array $teamNames */ /** @var array $others */ /** @var array $past */ ?>
<h1>Owners</h1>
<?php require __DIR__ . '/_subnav.php'; ?>
<?php if ($saved): ?><div class="a-flash a-flash--ok">Saved.</div><?php endif; ?>
<?php if ($bad): ?><div class="a-flash a-flash--err">Not saved, because they aren't valid email addresses: <?= esc(implode(', ', $bad)) ?></div><?php endif; ?>
<p class="a-hint">Sleeper doesn't share real names. Names entered here appear on the public site as Username (First Last); blank ones show the username alone. Emails are for league emails and owner sign-in, and never appear on the site. Leave one blank to skip that owner.</p>
<p class="a-hint">Team names come from Sleeper. A name typed here replaces Sleeper's for the <?= (int) $latest ?> season only; earlier seasons keep the names they had. Clear it to go back to Sleeper's.</p>
<form method="post" action="<?= mfl_admin_base() ?>/owners"><?= csrf_field() ?>
  <div class="a-table-scroll"><table>
    <thead><tr><th>Team name (<?= (int) $latest ?>)</th><th>Username</th><th>First and last name</th><th>Email</th></tr></thead>
    <tbody>
    <?php foreach ($franchises as $f): $t = $teamNames[(int) $f['id']] ?? null; ?>
      <tr>
        <td><input type="text" name="team_name[<?= (int) $f['id'] ?>]" value="<?= esc($t['name_override'] ?? '') ?>" maxlength="120"
                   placeholder="<?= esc($t['sleeper_name'] ?? $f['name']) ?>" aria-label="Team name for team <?= (int) $f['id'] ?>, blank for Sleeper's name"></td>
        <?php if ($f['owner_id']): ?>
        <td><?= esc($f['owner_name']) ?></td>
        <td><input type="text" name="real_name[<?= esc($f['owner_id']) ?>]" value="<?= esc($f['real_name']) ?>" maxlength="120"
                   aria-label="Real name for <?= esc($f['owner_name']) ?>"></td>
        <td><input type="email" name="email[<?= esc($f['owner_id']) ?>]" value="<?= esc($emails[$f['owner_id']] ?? '') ?>" maxlength="190"
                   aria-label="Email for <?= esc($f['owner_name']) ?>"></td>
        <?php else: ?>
        <td colspan="3"><span class="a-hint">No owner</span></td>
        <?php endif; ?>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>

  <?php if ($others): ?>
  <h2>Other league members</h2>
  <p class="a-hint">People in the Sleeper league who don't run a team on the site right now. A new owner shows here until their first season starts, and a former owner after they leave. Their names and emails can be filled in ahead of time.</p>
  <div class="a-table-scroll"><table>
    <thead><tr><th>Username</th><th>Status</th><th>First and last name</th><th>Email</th></tr></thead>
    <tbody>
    <?php foreach ($others as $o): ?>
      <tr>
        <td><?= esc($o['display_name']) ?></td>
        <td><?= isset($past[$o['id']]) ? 'Former owner' : 'Joining' ?></td>
        <td><input type="text" name="real_name[<?= esc($o['id']) ?>]" value="<?= esc($o['real_name']) ?>" maxlength="120"
                   aria-label="Real name for <?= esc($o['display_name']) ?>"></td>
        <td><input type="email" name="email[<?= esc($o['id']) ?>]" value="<?= esc($emails[$o['id']] ?? '') ?>" maxlength="190"
                   aria-label="Email for <?= esc($o['display_name']) ?>"></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
  <button class="a-btn" type="submit">Save</button>
</form>
