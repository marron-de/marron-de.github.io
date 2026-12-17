<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php include "../script.php" ?>

</head>

<body>


    <div class="wrap cs_wrap">     


    	<?php include $path."common/header.php" ?>

    	<?php include $path."common/fixed_nav.php" ?>

    	<?php include $path."common/navbox.php" ?>


		<!-- container -->
		<div class="container">

			<div class="sub_topbanner">
				<div class="banner">
					<p class="sub">Community</p>
					<p class="tit">커뮤니티</p>
				</div>
				<div class="breadcrumb_box inner2">
					<div class="breadcrumb">
						<a href="<?php echo $path ?>index.php" class="home"></a>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">커뮤니티</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>company/about.php" class="link">이사부소개</a>
									<a href="<?php echo $path ?>cruise/cruise1.php" class="link">상품안내</a>
									<a href="<?php echo $path ?>location/location.php" class="link">승선장소</a>
									<a href="<?php echo $path ?>guide/information.php" class="link">이용안내</a>
									<a href="<?php echo $path ?>community/notice.php" class="link on">커뮤니티</a>
									<a href="<?php echo $path ?>reservation/list.php" class="link">예약하기</a>
									<a href="<?php echo $path ?>mypage/bookings.php" class="link">마이페이지</a>
								</div>
							</div>
						</div>
						<span class="bar"></span>
						<div class="catebox">
							<button type="button" class="catetit cate_btn">
								<span class="txt">자주하는 질문</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>community/notice.php" class="link">공지사항</a>
									<a href="<?php echo $path ?>community/gallery.php" class="link">갤러리</a>
									<a href="<?php echo $path ?>community/contact.php" class="link">문의하기</a>
									<a href="<?php echo $path ?>community/faq.php" class="link on">자주하는 질문</a>
								</div>
							</div>
						</div>
					</div>
				</div>	
			</div>

			<section class="sub_section cs_sec faq">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">FAQ</p>
						<p class="s_txt2">자주하는 질문</p>
					</div>
					<div class="contbox">
						<div class="tab_wrap faq_wrap">
							<div class="tab_navbox">
								<div class="tab_nav on">
									<span class="link">전체</span>
								</div>
								<div class="tab_nav">
									<span class="link">운항 안내</span>
								</div>
								<div class="tab_nav">
									<span class="link">이용 안내</span>
								</div>
								<div class="tab_nav">
									<span class="link">기타 안내</span>
								</div>
							</div>
							<div class="tab_contbox">
								<div class="tab_cont on">
									<ul class="faq accordion">
										<li class="show">
											<div class="acc_tit">
												<span class="cate typeA">운항 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont" style="display: block;">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeB">이용 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeC">기타 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										
										<li>
											<div class="acc_tit">
												<span class="cate typeA">운항 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeB">이용 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeC">기타 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
									</ul>
								</div>
								<div class="tab_cont">
									<ul class="faq accordion">
										<li class="show">
											<div class="acc_tit">
												<span class="cate typeA">운항 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont" style="display: block;">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>	
										<li>
											<div class="acc_tit">
												<span class="cate typeA">운항 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeA">운항 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeA">운항 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeA">운항 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeA">운항 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
									</ul>
								</div>
								<div class="tab_cont">
									<ul class="faq accordion">
										<li class="show">
											<div class="acc_tit">
												<span class="cate typeB">이용 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont" style="display: block;">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>	
										<li>
											<div class="acc_tit">
												<span class="cate typeB">이용 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeB">이용 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeB">이용 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeB">이용 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeB">이용 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
									</ul>
								</div>
								<div class="tab_cont">
									<ul class="faq accordion">
										<li class="show">
											<div class="acc_tit">
												<span class="cate typeC">기타 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont" style="display: block;">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>	
										<li>
											<div class="acc_tit">
												<span class="cate typeC">기타 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeC">기타 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeC">기타 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeC">기타 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
										<li>
											<div class="acc_tit">
												<span class="cate typeC">기타 안내</span>
												<span class="tit">승선 시 신분증이 필요한가요?</span>
												<span class="plus"></span>
											</div>
											<ul class="acc_cont">
												<li>
													<div class="acc_desc">
														궁금한 사항을 편하게 문의하실 수 있습니다. <br>
														궁금한 사항을 편하게 문의하실 수 있습니다
													</div>
												</li>
											</ul>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>
			
        </div>


    	<?php include $path."common/mob_nav.php" ?> <!-- 모바일 노출 -->

    	<?php include $path."common/footer.php" ?>
		
    </div>


    <!-- JS -->
    <script src="<?php echo $path ?>js/common.js"></script>
	<script>	
		$(".header .h_nav > li").eq(4).addClass("active")
	</script>


</body>

</html>