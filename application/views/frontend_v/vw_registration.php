<?php $this->load->view("frontend_v/sections/vw_header.php"); ?>

<div role="main" class="main">
    <div class="row" style="height: calc( 100vh - 148px );">
        <div class="col-lg-4" style="background-size: cover;background-position: center;background-image:url('<?=base_url('public/img/demos/law-firm-2/generic/deneme.jpg'); ?>');">

        </div>
        <div class="col-lg-8" style="display:flex; justify-content:center; align-items:center;container-lg mt-3 border;">
            <form class="container p-3 my-3 bg-dark text-white col-lg-7 needs-validation was-validated" action="" method="POST" style="border-radius: 6px;" novalidate="novalidate">
                <h1 class="text-color-primary font-weight-bold text-10">Registration Form</h1>

                <?php if ($result && $result['state']): ?>
                    <div class="contact-form-success alert alert-success mt-4">
                        <strong>Success!</strong> <?= $result['message']; ?>
                    </div>
                <?php elseif(isset($result) && !$result['state']): ?>
                    <div class="contact-form-danger alert alert-danger mt-4">
                        <strong>Fail!</strong> <?= $result['message']; ?>
                        <?php if (isset($result['specialErrors']) && count($result['specialErrors']) > 0): ?>
                            <ul style="list-style: none">
                                <?php foreach ($result['specialErrors'] as  $message): ?>
                                    <li><?= $message; ?></li>
                                <?php endforeach ?>
                            </ul>
                        <?php endif ?>
                    </div>
                <?php elseif(isset($result) && isset($result['errors']) && !empty($result['errors'])): ?>
                    <div class="contact-form-danger alert alert-danger mt-4">
                        <strong>Fail!</strong> <?= $result['errors']; ?>
                    </div>
                <?php endif ?>

                <div class="col">
                    <div class="row">
                        <div class="form-group col-lg-6">
                            <label class="form-label" for="education">Seminar Title*</label>
                            <div class="custom-select-1">
                                <select class="form-select form-control h-auto py-2"
                                        name="education" id="education" required="">
                                    <option value="">Choose...</option>
                                    <?php foreach ($educations as $index => $ed): ?>
                                        <option value="<?= $ed->id; ?>" <?= ($ed->id == $selected_course)?'selected=selected':''; ?>><?= $ed->title; ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-lg-6">
                            <label class="form-label">Title*</label>
                            <div class="custom-select-1">
                                <select class="form-select form-control h-auto py-2"
                                        data-msg-required="Please select a city." name="title" required="">
                                    <?php foreach ($register_titles as $index => $rt): ?>
                                        <option value="<?= $rt->id; ?>"><?= $rt->title; ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-lg-6">
                            <label class="form-label mb-1 text-2" id="validationCustom03">Name and Surname </label>
                            <input type="text" value="" maxlength="100" id="validationCustom03"
                                   class="form-control text-3 h-auto py-2" name="name" required=""
                                   aria-invalid="true">
                        </div>
                        <div class="form-group col-lg-6">
                            <label class="form-label mb-1 text-2">Institution and Country</label>
                            <input type="text" value="" data-msg-required="Please enter your institution."
                                   data-msg-email="Please enter a valid institution." maxlength="100"
                                   class="form-control text-3 h-auto py-2" name="institution" required=""
                                   aria-invalid="true">
                        </div>
                        <div class="form-group col-lg-6">
                            <label class="form-label mb-1 text-2">Email Address*</label>
                            <input type="email" value="" data-msg-error="Please enter your email address." maxlength="100"
                                   class="form-control text-3 h-auto py-2" name="email" required=""
                                   aria-invalid="true">
                        </div>
                        <div class="form-group col-lg-6">
                            <label class="form-label mb-1 text-2">Phone Number*</label>
                            <input type="text" value="" data-msg-required="Please enter the ."
                                   maxlength="100"
                                   class="form-control text-3 h-auto py-2" name="phone" required="">
                        </div>
                        <div class="form-group col-lg-6">
                            <label class="form-label">Education Level*</label>
                            <div class="custom-select-1">
                                <select class="form-select form-control h-auto py-2"
                                        data-msg-required="Please select a city." name="education_level" required="">
                                    <?php foreach ($education_levels as $index => $el): ?>
                                        <option value="<?= $el->id; ?>"><?= $el->title; ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                        <div class="form-group col-lg-6">
                            <label class="form-label">How did you find us*</label>
                            <div class="custom-select-1">
                                <select class="form-select form-control h-auto py-2"
                                        data-msg-required="Please select a city." name="hearing" required="">
                                    <?php foreach ($hearings as $index => $hearing): ?>
                                        <option value="<?= $hearing->id; ?>"><?= $hearing->title; ?></option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-lg-6">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="accepting" class="custom-control-input" id="accepting" required>
                                    <label class="custom-control-label text-2" for="accepting"> Accept consent sentence</label>
                                </div>
                            </div>
                            <div class="form-group col-lg-6">
                                <input type="submit" value="Send Message" class="btn btn-primary btn-modern float-end registration-submit"
                                       data-loading-text="Loading...">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

</div>
<? $this->load->view('frontend_v/sections/vw_scripts.php'); ?>
