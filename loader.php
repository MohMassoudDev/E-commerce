  
  
  <?php 



  ?>
  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
      /* Preloader 
	https://ihatetomatoes.net/create-custom-preloading-screen/
*/
/* ==========================================================================
    Preloader   Author's custom styles
   ========================================================================== */
#loader-wrapper {
    position: fixed;
    top: 0; 
    left: 0; 
    width: 100%; 
    height: 100%; 
    z-index: 2000; 
}
#loader { 
    display: block; 
    position: relative; 
    left: 50%; 
    top: 50%; 
    width: 150px; 
    height: 150px; 
    margin: -75px 0 0 -75px; 
    border-radius: 50%; 
    border: 3px solid transparent; 
    border-top-color: #155472; /* Chrome, Opera 15+, Safari 5+ */
    animation: spin 2s linear infinite; /* Chrome, Firefox 16+, IE 10+, Opera */ 
    z-index: 2001; 
}
   #loader:before { 
    content: ""; 
    position: absolute; 
    top: 5px; 
    left: 5px; 
    right: 5px; 
    bottom: 5px; 
    border-radius: 50%; 
    border: 3px solid transparent;
    border-top-color: black; /* Chrome, Opera 15+, Safari 5+ */
    animation: spin 2s linear infinite; /* Chrome, Firefox 16+, IE 10+, Opera */ 
}

#loader:after { 
    content: ""; 
    position: absolute; 
    top: 15px; 
    left: 15px; 
    right: 15px; 
    bottom: 15px; 
    border-radius: 50%; 
    border: 3px solid transparent;
    border-top-color: #D87151; /* Chrome, Opera 15+, Safari 5+ */ 
    animation: spin 2.5s linear infinite; /* Chrome, Firefox 16+, IE 10+, Opera */ 
}

@keyframes spin {
	0%   {  /* Chrome, Opera 15+, Safari 3.1+ */  /* IE 9 */
		transform: rotate(0deg);  /* Firefox 16+, IE 10+, Opera */
	}
	100% {  /* Chrome, Opera 15+, Safari 3.1+ */  /* IE 9 */
		transform: rotate(360deg);  /* Firefox 16+, IE 10+, Opera */
	}
}

#loader-wrapper .loader-section { 
    position: fixed; 
    top: 0; 
    width: 100%; 
    height: 100%; 
    background: rgba(255, 255, 255, 0.73); 
    z-index: 2000;  /* Chrome, Opera 15+, Safari 3.1+ */  /* IE 9 */ 
    transform: translate(0);  /* Firefox 16+, IE 10+, Opera */
}

#loader-wrapper .loader-section.section-left {
     left: 0; 
}

#loader-wrapper .loader-section.section-right {
     right: 0; 
}

/* Loaded */

.loaded #loader {
	opacity: 0;  
	transition: all 2.3s ease-out;
}
.loaded #loader-wrapper {
	/* visibility: hidden;  Chrome, Opera 15+, Safari 3.1+  IE 9 */
	transform: translateX(-100%);  /* Firefox 16+, IE 10+, Opera */  
    transform: translateY(-100%);  /* Firefox 16+, IE 10+, Opera */ 
	transition: all 0.8s 2s ease-out;
}
/* JavaScript Turned Off */
.no-js #loader-wrapper { display: none; }
/*============ Preloader ends ==================================*/
  </style>
<body>
    
</body>
</html>
  
  
  
  <!-- Preloader, https://ihatetomatoes.net/create-custom-preloading-screen/ -->
  <div id="loader-wrapper">            
    <div id="loader"></div>
    <div class="loader-section section-left"></div>
    <div class="loader-section section-right"></div>
  </div>