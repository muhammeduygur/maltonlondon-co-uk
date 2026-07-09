<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            <?php echo "<b>$item->title</b> kaydını düzenliyorsunuz"; ?>
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-body">
                <form action="<?php echo base_url("services/update/$item->id"); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Başlık</label>
                        <input class="form-control" placeholder="Başlık" name="title" value="<?php echo $item->title; ?>">
                        <?php if(isset($form_error)){ ?>
                            <small class="pull-right input-form-error"> <?php echo form_error("title"); ?></small>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea name="description" class="form-control"  data-options="{height: 250}"><?php echo $item->description; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Detaylı Açıklama</label>
                        <textarea name="detail_of_descripton" class="m-0" data-plugin="summernote" data-options="{height: 250}"><?php echo $item->detail_of_descripton; ?></textarea>
                    </div>

                    <div class="col-md-8" style="padding: 0px !important;">
                        <div class="form-group col-md-12" style="padding: 0">
                            <label for="control-demo-6" class="">Dil Seçiniz</label>
                            <div id="control-demo-6" class="">
                                <select class="form-control news_type_select" name="language">
                                    <?php foreach($language as $languages){ ?>
                                        <?php $item->language = isset($form_error) ? set_value("language") : $item->language ?>
                                        <option
                                            <?php echo ($languages->lan_id === $item->language) ? "selected" : ""; ?>
                                                value="<?php echo $languages->lan_id; ?>"><?php echo $languages->lan_tag; ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-md-12" style="padding: 0">
                            <label for="control-demo-6" class="">Servis türü</label>
                            <div id="control-demo-6" class="">
                                <input class="form-control" placeholder="Servis Tipi" name="services_type" value="<?php echo $item->services_type; ?>">
                            </div>
                        </div>
                        <div class="form-group col-md-12" style="padding: 0">
                            <label for="control-demo-6" class="">Servis Ücreti</label>
                            <div id="control-demo-6" class="">
                                <input class="form-control" placeholder="Servis Ücreti" name="price" value="<?php echo $item->price; ?>">
                            </div>
                        </div>

                        <div class="form-group col-md-12" style="padding: 0">
                            <label for="control-demo-6" class="">Servis Resim</label>
                            <div id="control-demo-6" class="">
                                <select class="form-control news_type_select" name="service_img">
                                    <?php foreach ($img as $img): ?>
                                        <option value="<?php echo $img->id; ?>"><?php echo $img->title; ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="col-md-12">
                            <label for="datetimepicker1">Servis Tarihi</label>
                            <input type="hidden" name="date" id="datetimepicker1" data-plugin="datetimepicker"
                                   data-options="{inline: true, viewMode: 'days', format : 'YYYY-MM-DD HH:mm:ss'}" value="<?php echo $item->date; ?>"/>
                        </div><!-- END column -->

                    </div>

                    <div class="row">

                        <div class="col-md-1 image_upload_container">
                            <img src="<?php echo base_url("uploads/$viewFolder/$item->img_url"); ?>" alt="" class="img-responsive">
                        </div>

                        <div class="col-md-9 form-group image_upload_container">
                            <label>Görsel Seçiniz</label>
                            <input type="file" name="img_url" class="form-control">
                        </div>

                    </div>
                    <button type="submit" class="btn btn-primary btn-md btn-outline">Güncelle</button>
                    <a href="<?php echo base_url("services"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
</div>