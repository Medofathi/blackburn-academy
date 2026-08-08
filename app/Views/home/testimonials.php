<section class="py-5 bg-light">

<div class="container">

<div class="text-center mb-5">

<h2 class="display-5 fw-bold">

What Our Students Say

</h2>

</div>

<div class="row g-4">

<?php

$testimonials=[

['John','Australia','Excellent learning platform!'],
['Sarah','Kenya','Professional instructors and practical lessons.'],
['Ahmed','UAE','The accounting courses changed my career.']

];

foreach($testimonials as $t):

?>

<div class="col-lg-4">

<div class="card border-0 shadow h-100">

<div class="card-body text-center">

<img src="<?= ASSET_URL ?>/images/avatar.png"

class="rounded-circle mb-3"

width="80">

<h5><?= $t[0] ?></h5>

<p class="text-muted"><?= $t[1] ?></p>

<p>

⭐⭐⭐⭐⭐

</p>

<p><?= $t[2] ?></p>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</div>

</section>