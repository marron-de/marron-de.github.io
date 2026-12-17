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
								<span class="txt">공지사항</span>
								<span class="arrow"></span>
							</button>
							<div class="popup cate_popup">
								<div class="linkbox">
									<a href="<?php echo $path ?>community/notice.php" class="link on">공지사항</a>
									<a href="<?php echo $path ?>community/gallery.php" class="link">갤러리</a>
									<a href="<?php echo $path ?>community/contact.php" class="link">문의하기</a>
									<a href="<?php echo $path ?>community/faq.php" class="link">자주하는 질문</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<section class="sub_section cs_sec">
				<div class="inner2">
					<div class="sub_titbox">
						<p class="s_txt1">NOTICE</p>
						<p class="s_txt2">공지사항</p>
					</div>
					<div class="contbox cs_view">
						<div class="titlebox">
							<div class="leftbox">
								<p class="tit">
									게시물 제목입니다. 게시물 제목입니다. 게시물 제목입니다. 게시물 제목입니다.
								</p>
								<div class="info">
									<span class="txt writer">주식회사 여수크루즈</span>
									<span class="bar"></span>
									<span class="txt date">2026.12.01</span>
								</div>
							</div>							
							<div class="rightbox">
								<button type="button" class="btn on">
									<i class="icon" data-lucide="thumbs-up"></i>
								</button>
								<button type="button" class="btn">
									<i class="icon" data-lucide="file-pen"></i>
								</button>
								<button type="button" class="btn">
									<i class="icon" data-lucide="trash"></i>
								</button>
							</div>
						</div>
						<div class="contbox">
							<img src="<?php echo $path ?>img/view_img.jpg" alt="">
							<br><br>
							<p>
								게시물 내용입니다. 게시물 내용입니다. 게시물 내용입니다. 
								<br>
								게시물 내용입니다. 게시물 내용입니다. 게시물 내용입니다. 
								<br>
								게시물 내용입니다. 게시물 내용입니다. 게시물 내용입니다. 
								<br>
								게시물 내용입니다. 게시물 내용입니다. 게시물 내용입니다. 
							</p>
						</div>						
						<div class="cmtbox">
							<div class="titbox">
								<p class="tit">
									댓글 <span class="num">2</span>
								</p>
							</div>
							<div class="listbox">
								<div class="item">
									<div class="thumbox">
										<img src="<?php echo $path ?>img/profile_img.png" alt="" class="img cover">
									</div>
									<div class="txtbox">
										<div class="info">
											<p class="txt">홍길동</p>
											<div class="bar"></div>
											<p class="txt">2026.01.16</p>
										</div>
										<p class="desc">
											테스트 댓글입니다. 테스트 댓글입니다. 테스트 댓글입니다. 테스트 댓글입니다. 테스트 댓글입니다. 
										</p>
									</div>
									<div class="btnbox">
										<button type="button" class="button typeB btn">
											수정
										</button>
										<button type="button" class="button typeB btn">
											삭제
										</button>
									</div>
								</div>
								<div class="item">
									<div class="thumbox">
										<img src="<?php echo $path ?>img/profile_img.png" alt="" class="img cover">
									</div>
									<div class="txtbox">
										<div class="info">
											<p class="txt">홍길동</p>
											<div class="bar"></div>
											<p class="txt">2026.01.16</p>
										</div>
										<p class="desc">
											테스트 댓글입니다. 테스트 댓글입니다. <br>
											테스트 댓글입니다. 테스트 댓글입니다. <br>
											테스트 댓글입니다. 테스트 댓글입니다. <br>
											테스트 댓글입니다. 테스트 댓글입니다. <br>
											테스트 댓글입니다. 테스트 댓글입니다.
										</p>
									</div>
									<div class="btnbox">
										<button type="button" class="button typeB btn">
											수정
										</button>
										<button type="button" class="button typeB btn">
											삭제
										</button>
									</div>
								</div>
							</div>
							<div class="writebox form_box">
								<div class="form_item input_box full">
									<div class="input_flex">
										<input type="text" class="input_text full" placeholder="이름">
										<input type="password" class="input_text full" placeholder="비밀번호">
									</div>
								</div>
								<div class="form_item input_box full">
									<div class="input_flex">
										<textarea class="input_text full" placeholder="댓글을 입력해주세요."></textarea>
									</div>
								</div>
								<div class="form_item bottom full">
									<div class="captcha_box">
										<!-- pc -->
										<div class="pc">
											<fieldset id="captcha" class="kcaptcha">
												<legend><label for="captcha_key">자동등록방지</label></legend>
												<img src="<?php echo $path ?>img/kcaptcha_img.png" alt="" class="captcha_img">
												<input type="text" name="captcha_key" id="captcha_key" required="" class="captcha_key captcha_box required" size="6" maxlength="6" placeholder="숫자 6자리">
												<button type="button" id="captcha_mp3" class="captcha_mp3"><span></span>숫자음성듣기</button>
												<button type="button" id="captcha_reload" class="captcha_reload"><span></span>새로고침</button>
												<span id="captcha_info" class="captcha_info">자동등록방지 숫자를 순서대로 입력하세요.</span>
											</fieldset>
										</div>
										<!-- mobile -->
										<div class="tablet">
											<fieldset id="captcha" class="kcaptcha m_captcha">
												<legend><label for="captcha_key">자동등록방지</label></legend>
												<audio id="captcha_audio" class="captcha_audio" controls="" src="https://marronde.com/project/data/cache/kcaptcha-b2406b22399ab187020d5f6a732c1f5f_1797521122.mp3?t=1797521122343"></audio>
												<img src="<?php echo $path ?>img/kcaptcha_img.png" alt="" class="captcha_img">
												<input type="text" name="captcha_key" id="captcha_key" required="" class="captcha_key captcha_box required" size="6" maxlength="6" placeholder="숫자 6자리">
												<button type="button" id="captcha_reload" class="captcha_reload"><span></span>새로고침</button>
												<span id="captcha_info" class="captcha_info">자동등록방지 숫자를 순서대로 입력하세요.</span>
											</fieldset>
										</div>
									</div>
									<button type="button" class="button typeA auto cmt_btn">댓글 쓰기</button>
								</div>
							</div>
						</div>
						<div class="bottombox">
							<div class="leftbox">
								<a href="" class="paging_btn">
									<div class="btn">
										<img src="<?php echo $path ?>img/ico_prev.png" alt="" class="icon">
										<span class="txt">이전글</span>
									</div>
									<p class="title">이전글이 없습니다.</p>
								</a>
							</div>
							<a href="<?php echo $path ?>community/notice.php" class="button typeB auto wid140">목록</a>
							<div class="rightbox">
								<a href="" class="paging_btn">
									<div class="btn">
										<span class="txt">다음글</span>
										<img src="<?php echo $path ?>img/ico_next.png" alt="" class="icon">
									</div>
									<p class="title">테스트 타이틀입니다. 테스트 타이틀입니다. 테스트 타이틀입니다. </p>
								</a>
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