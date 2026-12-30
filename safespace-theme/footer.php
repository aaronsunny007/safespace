<footer class="ss-footer">
	<div class="ss-wrap">
		<div class="ss-footer__brand">
			<p class="ss-logo"><?php echo ss_art( 'mark' ); ?><span>SafeSpace</span></p>
			<p>A safer, more connected digital world.</p>
			<p>SafeSpace is an independent portfolio demonstration. It is not connected to any safeguarding organisation, nobody monitors it and it collects no personal details.</p>
		</div>
		<nav aria-label="Footer">
			<h2>Explore</h2>
			<ul>
				<?php foreach ( array( 'teachers' => 'Teachers', 'parents' => 'Parents and carers', 'young-people' => 'Young people', 'resources' => 'All guidance' ) as $slug => $label ) : ?>
					<li><a href="<?php echo esc_url( home_url( "/$slug/" ) ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
		<nav aria-label="About this site">
			<h2>About</h2>
			<ul>
				<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About SafeSpace</a></li>
				<li><a href="<?php echo esc_url( home_url( '/accessibility/' ) ); ?>">Accessibility</a></li>
			</ul>
		</nav>
		<div>
			<h2>Real support</h2>
			<ul>
				<li>Emergency: <a href="tel:999">999</a></li>
				<li><a href="https://www.childline.org.uk/">Childline</a>: <a href="tel:08001111">0800 1111</a></li>
				<li><a href="https://www.nspcc.org.uk/helpline/">NSPCC Helpline</a>: <a href="tel:08088005000">0808 800 5000</a></li>
				<li><a href="<?php echo esc_url( home_url( '/get-help/' ) ); ?>">More ways to get help</a></li>
			</ul>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
