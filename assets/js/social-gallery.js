(function(){
  'use strict';
  function initSocialGallery(){
    document.querySelectorAll('.ts-social').forEach(function(section){
      var modal=section.querySelector('.ts-social-lightbox'); if(!modal) return;
      var modalImage=modal.querySelector('img'), closeButton=modal.querySelector('.ts-social-lightbox-close'), previousFocus=null;
      function close(){ modal.hidden=true; modalImage.src=''; document.body.classList.remove('ts-social-lightbox-open'); if(previousFocus) previousFocus.focus(); }
      section.querySelectorAll('.ts-social-lightbox-trigger').forEach(function(button){ button.addEventListener('click',function(){ previousFocus=button; modalImage.src=button.getAttribute('data-full')||''; modalImage.alt=button.getAttribute('data-alt')||''; modal.hidden=false; document.body.classList.add('ts-social-lightbox-open'); closeButton.focus(); }); });
      closeButton.addEventListener('click',close);
      modal.addEventListener('click',function(event){ if(event.target===modal) close(); });
      document.addEventListener('keydown',function(event){ if(!modal.hidden && event.key==='Escape') close(); });
    });
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',initSocialGallery); else initSocialGallery();
})();
