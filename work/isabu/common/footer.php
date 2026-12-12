<!-- footer -->
<footer id="footer" class="footer">
	<div class="f_inner inner">
		<div class="f_top">
			<div class="f_logobox">
				<img src="<?php echo $path ?>img/logo_w.png" alt="" class="logo">
			</div>
			<ul class="f_contbox accordion mob_acc">
				<li class="f_contitem f_contitem1">
					<p class="f_tit acc_tit">
						<span class="tit">주식회사 여수크루즈</span>
						<span class="arrow"></span>
					</p>
					<ul class="acc_cont">
						<li class="f_cont">
							<div class="f_infobox">
								<p class="f_txt">
									<span class="tit">대표</span>
									<span class="desc">이철호</span>
								</p>
								<p class="f_txt">
									<span class="tit">주소</span>
									<span class="desc">전라남도 여수시 돌산읍 돌산로 3617-18</span>
								</p>
								<p class="f_txt full">
									<span class="tit">사업자등록번호</span>
									<span class="desc">708-81-03755</span>
								</p>
								<p class="f_txt full">
									<span class="tit">통신판매신고</span>
									<span class="desc">제2026-전남여수-0050호</span>
								</p>
							</div>
						</li>
					</ul>
				</li>
				<li class="f_contitem f_contitem2">
					<p class="f_tit acc_tit">
						<span class="tit">크루즈 승선위치</span>
						<span class="arrow"></span>
					</p>
					<ul class="acc_cont">
						<li class="f_cont">
							<div class="txtbox">
								<p class="f_desc">평일 오전 9:00 ~ 오후 6:00</p>
								<p class="f_desc">점심 오후 12:00 ~ 오후 1:00</p>
							</div>
							<div class="btnbox">
								<a href="tel:+1588-0890" class="btn f_desc">현장전화</a>
								<a href="tel:+061-644-2000" class="btn f_desc">단체문의 </a>
							</div>
						</li>
					</ul>
				</li>
				<li class="f_contitem f_contitem3 f_contactbox">
					<p class="f_tit">상담 및 문의</p>
					<div class="f_contact">
						<a class="number" href="tel:+1833-5880">1833-5880</a>
						<div class="txtbox">
							<p class="f_desc">평일 오전 9:00 ~ 오후 6:00</p>
							<p class="f_desc">점심 오후 12:00 ~ 오후 1:00</p>
						</div>
					</div>
				</li>
			</ul>
		</div>	
		<div class="f_bottom">
			<div class="leftbox">
				<div class="f_navbox">
					<div class="btn" onclick="privacy_popup()">개인정보처리방침</div>
					<div class="btn" onclick="terms_popup()">서비스이용약관</div>
					<div class="btn" onclick="refund_popup()">취소 및 환불 정책</div>
				</div>
				<p class="copyright">
					©주식회사 여수크루즈. ALL RIGHTS RESERVED.
				</p>
			</div>
			<div class="rightbox">
				<div class="sns_box">
					<a href="" class="link" target="_balnk">
						<img src="<?php echo $path ?>img/ico_youtube.png" alt="" class="img">
					</a>
					<a href="" class="link" target="_balnk">
						<img src="<?php echo $path ?>img/ico_instagram.png" alt="" class="img">
					</a>
					<a href="" class="link" target="_balnk">
						<img src="<?php echo $path ?>img/ico_blog.png" alt="" class="img">
					</a>
					<a href="" class="link" target="_balnk">
						<img src="<?php echo $path ?>img/ico_facebook.png" alt="" class="img">
					</a>
					<a href="" class="link" target="_balnk">
						<img src="<?php echo $path ?>img/ico_kakao.png" alt="" class="img">
					</a>
				</div>
			</div>
		</div>
	</div>
</footer>


<?php include $path."common/terms_popup.php"; ?>

<?php include $path."common/privacy_popup.php" ?>

<?php include $path."common/refund_popup.php" ?>