<?php

// session_start();
// if(!isset($_SESSION['active']) || $_SESSION['active'] != true) {
//   header('Location: /go/login.php?error=forbidden');
//   exit;
// }

$adminRequired = false;
require_once __DIR__ . '/../../resources/permissions.php';

require_once __DIR__ . '/../../vendor/autoload.php';
require_once __DIR__ . '/../../resources/orm/config.php';

$query = new Art\PiecesQuery();
$piece = $query->findPK($_GET['id'])->toArray();

$active_page = "gallery";
$page_title = $piece['Title'];
$omit_main = true;
require_once(__DIR__ . "/../../resources/env.php");
require_once(__DIR__ . "/../../partials/dash-header.php");

?>

<div id="view-container">
  <div id="piece-stage">
    <img class="piece" src="<?php print($env['img_store_url'] . $piece['Thumbnail']); ?>.jpg" />
  </div>
  <aside id="piece-details">
    <div class="badge text-bg-primary rounded-pill mb-2">#<?php print((int)$piece['Id']); ?></div>
    <h1 class="mb-4"><?php print(h($piece['Title'])); ?></h1>
    <p class="value-header"><em>Collection</em></p><p class="value"><?php print(h($piece['Collection'])); ?></p>
    <?php if($piece['Subcollection']) { ?>
      <p class="value-header"><em>Subcollection</em></p><p class="value"><?php print(h($piece['Subcollection'])); ?></p>
    <?php } ?>
    <?php if($piece['StartDate']) { ?>
      <p class="value-header"><em>Started on</em></p><p class="value"><?php print(h($piece['StartDate'])); ?></p>
    <?php } ?>
    <p class="value-header"><em>Finished on</em></p><p class="value"><?php print(h($piece['EndDate'])); ?></p>
    <?php if($piece['Location']) { ?>
      <p class="value-header"><em>Creation location(s)</em></p><p class="value"><?php print(h($piece['Location'])); ?></p>
    <?php } ?>
    <p class="value-header"><em>Size</em></p><p class="value"><?php print(h($piece['SizeHeight'])." x ".h($piece['SizeWidth'])." ".h($piece['SizeUnit'])); ?></p>
    <p class="value-header"><em>Color temperature</em></p><p class="value"><?php print(h($piece['Temperature']));?></p>
    <p class="value-header"><em>Background color</em></p><p class="value"><?php print(h($piece['Background']));?></p>
    <?php if($piece['Colors']) { ?>
      <p class="value-header"><em>Primary colors</em></p><p class="value"><?php print(h($piece['Colors']));?></p>
    <?php } ?>
    <?php if($piece['Description']) { ?>
      <p class="value-header"><em>Visual description</em></p>
      <textarea id="Description"><?php print(h($piece['Description'])); ?></textarea>
    <?php } ?>
    <?php if($piece['Story']) { ?>
      <p class="value-header"><em>Story</em></p>
      <textarea id="Story"><?php print(h($piece['Story'])); ?></textarea>
    <?php } ?>
    <?php if($piece['Notes']) { ?>
      <p class="value-header"><em>Notes</em></p>
      <textarea id="Notes"><?php print(h($piece['Notes'])); ?></textarea>
    <?php } ?>
    <?php if($piece['AITrainingForm']) { ?>
      <p class="value-header"><em>AI training data: Form description</em></p>
      <textarea id="AITrainingForm"><?php print(h($piece['AITrainingForm'])); ?></textarea>
    <?php } ?>
    <?php if($piece['AITrainingColored']) { ?>
      <p class="value-header"><em>AI training data: Colored form description</em></p>
      <textarea id="AITrainingColored"><?php print(h($piece['AITrainingColored'])); ?></textarea>
    <?php } ?>
    <?php if($piece['AITrainingFinal']) { ?>
      <p class="value-header"><em>AI training data: Final piece description</em></p>
      <textarea id="AITrainingFinal"><?php print(h($piece['AITrainingFinal'])); ?></textarea>
    <?php } ?>
    <p class="value-header"><em>Image asset</em></p><p class="value"><a href="<?php print($env['img_store_url'] . $piece['Thumbnail']); ?>.jpg"><?php print(h($piece['Thumbnail']));?></a></p>

    <div class="p-btn-group">
      <a href="/go/piece/edit.php?id=<?php print((int)$piece['Id']); ?>" class="btn btn-outline-warning btn-lg btn-w-icn" role="button">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 512"><path class="btn-icn btn-icn-warning" d="M560 256C551.2 256 544 263.2 544 272V448c0 17.67-14.33 32-32 32H64c-17.67 0-32-14.33-32-32V192c0-17.67 14.33-32 32-32h240C312.8 160 320 152.8 320 144S312.8 128 304 128H63.1C28.65 128 0 156.7 0 192v256c0 35.35 28.65 64 63.1 64h447.1c35.35 0 63.1-28.65 63.1-63.1L576 272C576 263.2 568.8 256 560 256zM640 76.14c0-12.28-4.686-24.57-14.06-33.94l-28.13-28.14C588.4 4.688 576.2 0 563.9 0s-24.57 4.688-33.94 14.06l-207.5 207.5C313.5 230.5 307.4 241.9 304.9 254.3l-16.66 83.35c-.162 .8104-.2393 1.612-.2393 2.396C288 346.6 293.4 352 299.1 352c.7852 0 1.586-.0781 2.398-.2402l83.35-16.67c12.39-2.479 23.77-8.566 32.7-17.5l207.5-207.5C635.3 100.7 640 88.42 640 76.14zM395.8 294.1c-4.48 4.48-10.13 7.506-16.35 8.748L325.5 314.5l10.78-53.93c1.244-6.219 4.27-11.88 8.754-16.36l146.3-146.3l50.76 50.76L395.8 294.1zM603.3 87.45l-38.62 38.62l-50.76-50.76l38.62-38.62C556.6 32.61 561.4 32 563.9 32s7.236 .6094 11.31 4.686l28.13 28.14C607.4 68.9 608 73.66 608 76.14C608 78.61 607.4 83.38 603.3 87.45zM104 320c0 13.25 10.75 24 24 24S152 333.3 152 320c0-13.26-10.75-24-24-24S104 306.7 104 320zM200 320c0 13.25 10.75 24 24 24S248 333.3 248 320c0-13.26-10.75-24-24-24S200 306.7 200 320z"/></svg>
        <br />Edit
      </a>
      <a href="/go/cfa/new.php?id=<?php print((int)$piece['Id']); ?>" class="btn btn-outline-success btn-lg btn-w-icn" role="button">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512"><path class="btn-icn btn-icn-success" d="M502.8 241.5l-240-112c-4.312-2-9.25-2-13.56 0l-240 112C3.594 244.1 0 249.9 0 256.1S3.594 267.9 9.219 270.5l240 112c2.156 1 4.448 1.572 6.76 1.572s4.646-.5723 6.802-1.572l240-112C508.4 267.9 512 262.3 512 256.1S508.4 244.1 502.8 241.5zM256 350.3L53.84 256L256 161.7L458.2 256L256 350.3zM502.8 369.5l-68.56-32c-8.031-3.688-17.53-.2813-21.28 7.734c-3.75 8-.2813 17.53 7.719 21.27L458.2 384L256 478.3L53.84 384l37.5-17.5c8-3.734 11.47-13.27 7.719-21.27c-3.75-8.016-13.31-11.42-21.28-7.734l-68.56 32C3.594 372.1 0 377.8 0 384s3.594 11.85 9.219 14.47l240 112C251.4 511.5 253.7 512 255.1 512s4.645-.5 6.801-1.5l240-112C508.4 395.9 512 390.2 512 384S508.4 372.1 502.8 369.5zM368 96H416v48C416 152.8 423.2 160 432 160S448 152.8 448 144V96h48C504.8 96 512 88.84 512 80S504.8 64 496 64H448V16C448 7.156 440.8 0 432 0S416 7.156 416 16V64h-48C359.2 64 352 71.16 352 79.1S359.2 96 368 96z"/></svg>
        <br />New CFA
      </a>
    </div>
  </aside>
</div>

<script src="/assets/js/simplemde.min.js"></script>
<script type="text/javascript">

  <?php if($piece['Notes']) { ?>
    var simplemdeNotes = new SimpleMDE({
      element: document.getElementById("Notes"),
      toolbar: false
    });
    simplemdeNotes.togglePreview();
  <?php } ?>

  <?php if($piece['Story']) { ?>
    var simplemdeStory = new SimpleMDE({
      element: document.getElementById("Story"),
      toolbar: false
    });
    simplemdeStory.togglePreview();
  <?php } ?>

  <?php if($piece['Description']) { ?>
    var simplemdeDescription = new SimpleMDE({
      element: document.getElementById("Description"),
      toolbar: false
    });
    simplemdeDescription.togglePreview();
  <?php } ?>

  <?php if($piece['AITrainingForm']) { ?>
    var simplemdeAITrainingForm = new SimpleMDE({
      element: document.getElementById("AITrainingForm"),
      toolbar: false
    });
    simplemdeAITrainingForm.togglePreview();
  <?php } ?>

  <?php if($piece['AITrainingColored']) { ?>
    var simplemdeAITrainingColored = new SimpleMDE({
      element: document.getElementById("AITrainingColored"),
      toolbar: false
    });
    simplemdeAITrainingColored.togglePreview();
  <?php } ?>

  <?php if($piece['AITrainingFinal']) { ?>
    var simplemdeAITrainingFinal = new SimpleMDE({
      element: document.getElementById("AITrainingFinal"),
      toolbar: false
    });
    simplemdeAITrainingFinal.togglePreview();
  <?php } ?>

</script>

<?php require_once(__DIR__ . "/../../partials/dash-footer.php"); ?>