<?php $ses = new \Core\Session ?>

	<div class="class_1" >
		<div class="class_27" >
			<img src="<?=ROOT?>/assets/images/jslogo3.webp" style="width:50px;height:50px;" class="class_3" >
			<h1 class="class_16"  >
				My Javascript Website
			</h1>
			<div class="class_28"  >
				Copyright 2025. All rights reserved
			</div>
		</div>
		<div class="class_29" >
			<h4 class="class_30"  >
				Quick Links:
			</h4>
			<a href="#" class="class_31"  >
				Home
			</a>
			<a href="#" class="class_31"  >
				Latest
			</a>
			<a href="#" class="class_31"  >
				Popular
			</a>
		</div>
		<div class="class_29" >
			<h4 class="class_30"  >
				User Links:
			</h4>
			<?php if($ses->is_logged_in() && $ses->user('role') == 'admin'):?>
				<a href="<?=ROOT?>/admin" class="class_31"  >
					Admin
				</a>
			<?php endif;?>
			<?php if($ses->is_logged_in()):?>
				<a href="<?=ROOT?>/logout" class="class_31"  >
					Logout
				</a>
			<?php else:?>
				<a href="<?=ROOT?>/login" class="class_31"  >
					Login
				</a>
				<a href="<?=ROOT?>/signup" class="class_31"  >
					Signup
				</a>
			<?php endif;?>
		</div>
		<div class="class_29" >
			<h4 class="class_30"  >
				More Links:
			</h4>
			<?php if($ses->is_logged_in() && $ses->user('role') == 'admin'):?>
				<a href="<?=ROOT?>/video/new" class="class_31"  >
					Upload Video
				</a>
				<a href="<?=ROOT?>/playlist/new" class="class_31"  >
					New Playlist
				</a>
			<?php endif;?>
		</div>
	</div>

</body>
</html>