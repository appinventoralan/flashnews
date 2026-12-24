<footer class="site-footer">
    <div class="container">
        <p>Copyright &copy; <?php echo date('Y'); ?> <strong><?php bloginfo('name'); ?></strong>. All rights reserved.</p>
    </div>
</footer>

<!-- Built-in AI Chatbot Widget (Fixed Bottom-Right) -->
<button class="chatbot-toggle" id="chatbotToggle" aria-label="Open Assistant">
    Ask FlashNews
</button>

<div class="chatbot-window" id="chatbotWindow">
    <div class="chatbot-header">
        <h3><span class="chatbot-dot"></span> FlashNews Assistant</h3>
        <button class="chatbot-close" id="chatbotClose" aria-label="Close">&times;</button>
    </div>
    <div class="chatbot-messages" id="chatbotMessages">
        <div class="chat-msg bot">
            Hi. I'm your FlashNews assistant. Ask for the latest headlines or type any topic to search.
        </div>
    </div>
    <div class="chat-chips">
        <button class="chat-chip" data-query="latest news">Latest News</button>
        <button class="chat-chip" data-query="help">How to Search</button>
    </div>
    <form class="chatbot-input-area" id="chatbotForm">
        <input type="text" id="chatbotInput" placeholder="Ask something..." autocomplete="off" required>
        <button type="submit">Send</button>
    </form>
</div>

<?php wp_footer(); ?>
</body>
</html>
