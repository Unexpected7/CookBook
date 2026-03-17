// Fetch auth status and toggle login/logout link visibility; handle logout action
(function(){
  const loginEl = document.getElementById('login-link');
  const logoutEl = document.getElementById('logout-link');
  if(!loginEl && !logoutEl) return;

  function setState(loggedIn){
    if(loginEl) loginEl.style.display = loggedIn ? 'none' : '';
    if(logoutEl) logoutEl.style.display = loggedIn ? '' : 'none';
  }

  fetch('auth.php', {credentials:'same-origin'})
    .then(r=>r.json())
    .then(data=> setState(!!(data && data.loggedin)))
    .catch(()=> setState(false));

  if(logoutEl){
    logoutEl.addEventListener('click', function(e){
      e.preventDefault();
      fetch('logout.php', {method:'POST', credentials:'same-origin'})
        .then(r=>r.json())
        .then(data=>{
          if(data && data.loggedout){
            setState(false);
            window.location.href = 'index1.html';
          } else {
            alert('Logout failed');
          }
        })
        .catch(()=> alert('Logout failed'));
    });
  }
})();
