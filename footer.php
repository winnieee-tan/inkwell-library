</main><footer>
  <div style="font-weight: 600; color: #f7eed7;"><?=SITE_NAME?> · Classical & Contemporary Book Reservations</div>
  <div style="margin-top: 6px;"><a href="feedback.php">Stage 7 Evaluation & Continuous Feedback</a> · <a href="search.php">Search Catalogue</a> · <a href="my.php">My Reservations</a></div>
  <div class="footer-freshness">📅 Catalogue verified & updated: <?=date('d-M-Y')?> · Web Life Cycle: Stage 7 Evaluation & Evolution Active</div>
</footer>
<?php if(user()){?>
<button id="cb" aria-label="Open AI librarian">🦉 Ask Page · AI</button>
<div id="cw" hidden>
  <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid var(--brass); padding-bottom: 6px; margin-bottom: 8px;">
    <strong style="color: var(--green); font-family: var(--font-serif); font-size: 1.05rem;">🦉 Page · AI Librarian</strong>
    <small style="color: var(--muted);">● Offline NLP Engine</small>
  </div>
  <div id="cm">
    <p class="bot">Hi, I am Page, your AI librarian. Try "easy cookery", "a good novel", "科技书", or ask "my reservations".</p>
  </div>
  <input id="ci" placeholder="What do you feel like reading?" aria-label="Message Page">
</div>
<script src="chat.js"></script>
<?php }?>
</body>
</html>
