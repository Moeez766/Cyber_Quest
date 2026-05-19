<div class="terminal" style="flex: 1; margin: 0; border-color: var(--accent-green);">
            <div class="terminal-header">
                <div class="dot red"></div><div class="dot yellow"></div><div class="dot green"></div>
                <span class="terminal-title">system ~ submit_flag</span>
            </div>
            <div class="terminal-body" style="padding: 30px;">
                <h2 style="color: var(--accent-green); margin-top: 0; font-family: 'Fira Code', monospace;">Submit Flag</h2>
                <p style="color: var(--text-muted); margin-bottom: 25px; line-height: 1.5;">Did you extract the flag? Submit it here to claim your points.</p>
                
                <form method="POST" action="<?php echo basename($_SERVER['PHP_SELF']); ?>">
                    <label class="auth-label">Found Flag:</label>
                    <input type="text" name="flag" class="auth-input" placeholder="FLAG{...}" required autocomplete="off">
                    
                    <button type="submit" name="flag_submit" class="auth-btn">Submit Flag</button>
                </form>
                
                <div style="margin-top: 20px;">
                    <?php echo isset($flag_message) ? $flag_message : ""; ?>
                </div>
            </div>
        </div>