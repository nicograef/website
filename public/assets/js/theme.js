(function () {
  var root = document.documentElement;
  var theme = 'light';
  try {
    if (localStorage.getItem('ng-theme') === 'dark') theme = 'dark';
  } catch (e) {
    // localStorage is blocked: the page starts in the light theme.
  }
  root.setAttribute('data-theme', theme);

  document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('theme-toggle').addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      root.setAttribute('data-theme', next);
      try {
        localStorage.setItem('ng-theme', next);
      } catch (e) {
        // localStorage is blocked: the choice holds for this page only.
      }
    });
  });
})();
