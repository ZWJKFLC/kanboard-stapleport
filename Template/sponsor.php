<?php if (isset($sponsor) && ($form = $sponsor()) !== ''): ?>
<tr><td colspan="<?= (int)$swimlane['nb_columns'] ?>"><?= $form ?></td></tr>
<?php endif ?>
