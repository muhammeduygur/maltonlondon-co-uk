<div class="panel panel-default">
    <div class="panel-heading bg-white">
        <div class="panel-title" style="display: flex;justify-content: space-between;font-size: 20px;">
            <div style="line-height: 32px;text-transform: initial;"><?php echo "<b>$item->name</b> kaydını inceliyorsunuz"; ?></div>
            <div style="display: flex;">
                <div style="line-height: 35px;text-transform: initial;padding-right: 10px;">Ödeme Durumu : </div>
                <input
                        data-url="<?php echo base_url("registration/isActiveSetter/$item->id"); ?>"
                        class="isPaid"
                        type="checkbox"
                        data-switchery
                        data-color="#10c469"
                    <?php echo (isset($item->isPaid) && $item->isPaid) ? "checked" : ""; ?>
                />
            </div>
        </div>
    </div>

    <div class="panel-body">
        <div class="row">
            <div class="col-sm-8 col-xs-6">
                <h4 class="fw-600"><?= isset($item->title->title)?$item->title->title:''; ?>  <?= $item->name; ?></h4>
                <p><span>Institution : </span><a href="#"><?= $item->institution; ?></a></p>
                <p>Telephone: <?= $item->phone; ?>
                <p>Email: <a href="mailto:<?= $item->email; ?>"><?= $item->email; ?></a>

                <h4 class="m-t-lg fw-600">Details To:</h4>
                <p><strong>Hearing</strong> : <?= (isset($item->hearing_source) && !empty($item->hearing_source))?$item->hearing_source->title:"Undefined"; ?></p>
                <p><strong>Education Level : </strong><?= (isset($item->education_level) && !empty($item->education_level))? $item->education_level->title :"Undefined";?></p>
                <p> </p>
            </div>
            <div class="col-sm-4 col-xs-6">
                <h4 class="fw-600 text-right">SEMINAR : <?= (isset($item->seminar) && !empty($item->seminar))?  $item->seminar->title :"Undefined"; ?> </h4>
                <h4 class="m-t-lg fw-600">Seminar Details:</h4>
                <div class="clearfix">
                    <p class="pull-left">Seminar Title : </p>
                    <p class="pull-right"><?= (isset($item->seminar) && !empty($item->seminar))?  $item->seminar->title :"Undefined"; ?> </p>
                </div>
                
                <div class="clearfix">
                    <p class="pull-left">Total <span class="sw-stat"><?php echo (isset($item->isPaid) && $item->isPaid) ? "paid" : "to be paid"; ?></span>:</p>
                    <p class="pull-right">$ <?= (isset($item->seminar) && !empty($item->seminar))?  $item->seminar->price :"Undefined"; ?> </p>
                </div>
                <div class="clearfix">
                    <p class="pull-left">Education Date :</p>
                    <p class="pull-right"><?= (isset($item->seminar) && !empty($item->seminar))?   $item->seminar->date:"Undefined"; ?></p>
                </div>
               
            </div>
        </div>
    </div><!-- .panel-body -->
</div>
<script>
    const checkbox = document.querySelector('.isPaid');
    checkbox.addEventListener('change', (event) => {
        if (event.currentTarget.checked) {
            document.querySelector('.sw-stat').innerHTML = 'paid';
        } else {
            document.querySelector('.sw-stat').innerHTML = 'to be paid';
        }
    });
</script>

