<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php foreach (array('success', 'error', 'info') as $type): ?>
	<?php $message = $this->session->flashdata($type); ?>
	<?php if ($message): ?>
		<div class="mx-auto mt-4 max-w-6xl px-4">
			<div class="rounded-xl border px-4 py-3 text-sm <?= $type === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : ($type === 'error' ? 'border-red-200 bg-red-50 text-red-700' : 'border-sky-200 bg-sky-50 text-sky-800') ?>">
				<?= html_escape($message) ?>
			</div>
		</div>
	<?php endif; ?>
<?php endforeach; ?>
