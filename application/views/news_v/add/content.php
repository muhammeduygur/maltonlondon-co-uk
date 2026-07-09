<div class="row">
    <div class="col-md-12">
        <h4 class="m-b-lg">
            Yeni Makale Ekle
        </h4>
    </div><!-- END column -->
    <div class="col-md-12">
        <div class="widget">
            <div class="widget-body">
                <form action="<?php echo base_url("news/save"); ?>" method="post" enctype="multipart/form-data">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Başlık</label>
                            <input class="form-control" placeholder="Başlık" name="title">
                            <?php if (isset($form_error)) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("title"); ?></small>
                            <?php } ?>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Yazar</label>
                            <input class="form-control" placeholder="Yazar" name="author">
                            <?php if (isset($form_error)) { ?>
                                <small class="pull-right input-form-error"> <?php echo form_error("author"); ?></small>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Açıklama</label>
                        <textarea name="description" class="m-0" data-plugin="summernote"
                                  data-options="{height: 250}"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="control-demo-6" class="">Haberin Türü</label>
                        <div id="control-demo-6" class="">
                            <select class="form-control news_type_select" name="news_type">
                                <option <?php echo (isset($news_type) && $news_type == "image") ? "selected" : ""; ?>
                                        value="image">Resim
                                </option>
                                <option <?php echo (isset($news_type) && $news_type == "video") ? "selected" : ""; ?>
                                        value="video">Video
                                </option>
                            </select>
                        </div>
                    </div><!-- .form-group -->

                    <?php if (isset($form_error)) { ?>

                        <div class="row">
                            <div class="form-group image_upload_container"
                                 style="display: <?php echo ($news_type == "image") ? "block" : "none"; ?>">
                                <label>Görsel Seçiniz</label>
                                <input type="file" name="img_url" class="form-control">
                            </div>

                            <div class="form-group video_url_container"
                                 style="display: <?php echo ($news_type == "video") ? "block" : "none"; ?>">
                                <label>Video URL</label>
                                <input class="form-control" placeholder="Video bağlantısını buraya yapıştırınız"
                                       name="video_url">
                                <?php if (isset($form_error)) { ?>
                                    <small class="pull-right input-form-error"> <?php echo form_error("video_url"); ?></small>
                                <?php } ?>
                            </div>
                        </div>


                    <?php } else { ?>


                        <div class="row">
                            <div class="form-group image_upload_container col-md-12">
                                <label>Görsel Seçiniz</label>
                                <input type="file" name="img_url" class="form-control">
                            </div>


                            <div class="form-group video_url_container col-md-12">
                                <label>Video URL</label>
                                <input class="form-control" placeholder="Video bağlantısını buraya yapıştırınız"
                                       name="video_url">
                            </div>
                        </div>


                    <?php } ?>

                    <div class="form-group">
                        <label for="control-demo-6" class="">Dil Seçiniz</label>
                        <div id="control-demo-6" class="">
                            <select class="form-control news_type_select" name="language">
                                <?php foreach ($language as $languages): ?>
                                    <option value="<?php echo $languages->lan_id; ?>"><?php echo $languages->lan_tag; ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label for="datetimepicker1">Haber Tarihi</label>
                            <input type="hidden" name="news_date" id="datetimepicker1" data-plugin="datetimepicker"
                                   data-options="{inline: true, viewMode: 'days', format : 'YYYY-MM-DD HH:mm:ss'}"/>
                        </div><!-- END column -->
                    </div>

                    <button type="submit" class="btn btn-primary btn-md btn-outline">Kaydet</button>
                    <a href="<?php echo base_url("news"); ?>" class="btn btn-md btn-danger btn-outline">İptal</a>
                </form>
            </div><!-- .widget-body -->
        </div><!-- .widget -->
    </div><!-- END column -->
</div>