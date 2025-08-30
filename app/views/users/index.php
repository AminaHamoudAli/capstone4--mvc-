<?php $title = 'قائمة المستخدمين'; $config = require BASE_PATH . '/config/config.php'; ?>
<h2>قائمة المستخدمين</h2>
<table>
  <thead>
    <tr>
      <th>#</th>
      <th>الاسم</th>
      <th>البريد</th>
      <th>تاريخ الإنشاء</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr>
        <td><?= (int)$u['id'] ?></td>
        <td><?= htmlspecialchars($u['name']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td><?= htmlspecialchars($u['created_at']) ?></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
