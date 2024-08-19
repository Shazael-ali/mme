<script>
	const close = document.querySelector('.close-icon');
	const overlay = document.querySelector('.overlay');
	const open = document.querySelector('.icon-menu');
	open.addEventListener('click',function(){
		overlay.classList.add('active');
	})
	close.addEventListener('click',function(){
		overlay.classList.remove('active');
	})
</script>