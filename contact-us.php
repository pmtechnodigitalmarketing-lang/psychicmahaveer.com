<!DOCTYPE HTML>
<html class="no-js" lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="keywords" content="">
    <title>Black-magic-remover</title>
	<?php
	include('header.php');
	?>
	<!-- service indicator banner -->
	<section class="page-title" style="background-image:url(images/6.jpg)">
    	<div class="auto-container">
        <!--	<h1>Contact us</h1>
            <ul class="page-breadcrumb">
            	<li><a href="index.php">Home</a></li>
                <li>Contact us</li>
            </ul>
            -->
        </div>
    </section>
	<section style="padding:40px 0px">
		<div class="container-fluid">
			<div class="container">
				<div class="row">
					<div class="col-md-4 col-sm-4 col-xs-12">
						<?php
						include('contact-in.php');
						?>
					</div>
					<div class="col-md-3"></div>
					<div class="col-md-4 col-sm-4 col-xs-12">
						<div class="text-center big-size"> <i class="fas fa-map-marker-alt"></i>
						  <p>
                            <?php echo $address ?>
                        </p>
						</div>
						<div class="text-center big-size"> <i class="fas fa-mobile-alt"></i>
						  <p><a href="tel:<?php echo $linkphone ?>"><?php echo $phone ?></a></p>
						</div>
						<div class="text-center big-size"> <i class="far fa-envelope-open"></i>
						  <p>
							<?php echo $email ?>
						  </p>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
	include('footer.php');
	?>
