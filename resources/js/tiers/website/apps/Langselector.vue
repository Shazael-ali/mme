<script>

    const languageSelect = document.querySelector('.lang-select');
    const selectedLang = document.querySelector('.selected-lang');
    const dropdown = document.querySelector('.dropdown');
    const arabicOption = document.querySelector('.ar');
    const englishOption = document.querySelector('.en');
	
    languageSelect.addEventListener('click', function() {
        dropdown.style.height = '30px';
        dropdown.classList.toggle('active');
		
         if (dropdown.classList.contains('active')) {
             dropdown.style.height = '54px';
         } else {
             dropdown.style.height = "0px";
         }
		
        arabicOption.addEventListener('click', function() {
            if (!arabicOption.classList.contains('active')) {
                arabicOption.classList.add('active');
                selectedLang.textContent = 'ع';
				englishOption.classList.remove('active');
				arabicOption.setAttribute('href', '{{ url.current({language: "ar"}) }}');
                changeLanguage(arabicOption.getAttribute('href'));
            } 
        });
		englishOption.addEventListener('click', function() {
           if (!englishOption.classList.contains('active')) {
                arabicOption.classList.remove('active');
                selectedLang.textContent = 'En';
                englishOption.classList.add('active');
				englishOption.setAttribute('href', '{{ url.current({language: "en"}) }}');
				changeLanguage(englishOption.getAttribute('href'));
            }
        });
	    function changeLanguage(url) {   
			window.location.href = url;
        } 
    });

</script>