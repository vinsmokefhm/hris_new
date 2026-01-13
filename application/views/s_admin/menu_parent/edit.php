<section class="content">
  	<div class="row">
		<div class="col-12">
			<div class="box">

				<div class="box-header with-border bg-gradient-success-dark text-white">
				  	<h3 class="box-title"><?php echo $title; ?></h3>				  		  
				</div>
				<?php echo form_open('update_func'); ?>
				<div class="box-body">
								  	
				  	<div class="row">
				  		<div class="col-12">
							<div class="form-group">
								<button type="submit" class="btn-rounded btn mb-2 bg-dark btn-sm">
									<i class="fa-solid fa-floppy-disk"></i> Update							
						  		</button>

								<a href="<?php echo base_url('edit_func/'.substr(sha1($data_func->id),5,6)); ?>" class="btn-rounded btn mb-2 bg-dark btn-sm"><i class="fa-solid fa-retweet"></i> Refresh</a>

								<a href="<?php echo base_url('menu_func'); ?>" class="btn-rounded btn mb-2 bg-dark btn-sm"><i class="fa-solid fa-right-from-bracket"></i> Back</a>
							</div>
						</div>

						<hr>

	                    <div class="form-group bg-brick-white">
	                        <div class="row">                   

	                            <div class="col-md-4 pb-2">
	                                <div class="form-group">                    
	                                    <label for="cmb_parent">Parent Menu :</label>
	                                    <input type="hidden" name="txt_id_func" id="txt_id_func" value="<?php echo substr(sha1($data_func->id),5,6); ?>">
	                                    <select class="form-select" name="cmb_parent" id="cmb_parent">
	                                        <option value="0"></option>
	                                <?php  
	                                    foreach ($menu_parent as $no => $menu_parent) 
	                                    {
	                                ?>
	                                    <option value="<?php echo $menu_parent->id; ?>" <?php if($data_func->parent_id == $menu_parent->id) {echo 'selected';} ?>><?php echo $menu_parent->title; ?></option>
	                                <?php                                  
	                                    }
	                                ?>
	                                    </select>
	                                </div>
	                            </div>

	                            <div class="col-md-4 pb-2">
	                                <div class="form-group">                    
	                                    <label for="txt_title">Title :</label>
	                                    <input type="text" name="txt_title" id="txt_title" class="form-control" value="<?php echo $data_func->title; ?>" required>
	                                </div>
	                            </div>

	                            <div class="col-md-4 pb-2">
	                                <div class="form-group">                    
	                                    <label for="txt_url">Url :</label>
	                                    <input type="text" name="txt_url" id="txt_url" class="form-control" value="<?php echo $data_func->url; ?>">
	                                </div>
	                            </div> 

	                            <div class="col-md-4 pb-2">
	                                <div class="form-group">                    
	                                    <label for="cmb_icon">Icon : </label>
	                                    <select class="form-select" name="cmb_icon" id="cmb_icon">
	                                        <option value="icon-Layout-grid" <?php if($data_func->icon == 'icon-Layout-grid') {echo 'selected';} ?>>Grid</option>
	                                        <option value="fa-solid fa-arrow-right" <?php if($data_func->icon == 'fa-solid fa-arrow-right') {echo 'selected';} ?>>Arrow</option>
	                                        <option value="icon-Commit" <?php if($data_func->icon == 'icon-Commit') {echo 'selected';} ?>>Comment</option>
	                                    </select>
	                                </div>
	                            </div>     

	                            <div class="col-md-4 pb-2">
	                                <div class="form-group">                    
	                                    <label for="cmb_urutan">Urutan :</label>
	                                    <select class="form-select" name="cmb_urutan" id="cmb_urutan">
	                                        <option value="1" <?php if($data_func->urutan == '1') {echo 'selected';} ?>>1</option>
	                                        <option value="2" <?php if($data_func->urutan == '2') {echo 'selected';} ?>>2</option>
	                                        <option value="3" <?php if($data_func->urutan == '3') {echo 'selected';} ?>>3</option>
	                                        <option value="4" <?php if($data_func->urutan == '4') {echo 'selected';} ?>>4</option>
	                                        <option value="5" <?php if($data_func->urutan == '5') {echo 'selected';} ?>>5</option>
	                                        <option value="6" <?php if($data_func->urutan == '6') {echo 'selected';} ?>>6</option>
	                                        <option value="7" <?php if($data_func->urutan == '7') {echo 'selected';} ?>>7</option>
	                                        <option value="8" <?php if($data_func->urutan == '8') {echo 'selected';} ?>>8</option>
	                                        <option value="9" <?php if($data_func->urutan == '9') {echo 'selected';} ?>>9</option>
	                                        <option value="10" <?php if($data_func->urutan == '10') {echo 'selected';} ?>>10</option>
	                                    </select>
	                                </div>
	                            </div>    

	                            <div class="col-md-4 pb-2">
	                                <div class="form-group">                    
	                                    <label for="cmb_status">Status :</label>
	                                    <select class="form-select" name="cmb_status" id="cmb_status">
	                                        <option value="1" <?php if($data_func->status == '1') {echo 'selected';} ?>>Aktif</option>
	                                        <option value="0" <?php if($data_func->status == '0') {echo 'selected';} ?>>Non Aktif</option>                                    
	                                    </select>
	                                </div>
	                            </div>                   

	                        </div>
	                    </div>                    
	                </div>

				</div>

				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
</section>