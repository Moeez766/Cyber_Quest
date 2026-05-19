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
            
            <div style="margin-top: 25px; padding-top: 15px; border-top: 1px solid var(--border-color);">
                    <?php echo $hint_message; ?>
                    
                    <?php if ($hint_unlocked): ?>
                        <div style="background: rgba(245, 158, 11, 0.1); border-left: 3px solid #f59e0b; padding: 15px;">
                            <strong style="color: #f59e0b; font-family: 'Fira Code', monospace;">[DECRYPTED HINT]:</strong> 
                            <span style="color: var(--text-muted);"><?php echo $hint_text; ?></span>
                        </div>
                    <?php else: ?>
                        <div style="background: rgba(10, 10, 15, 0.8); border: 1px dashed var(--border-color); padding: 15px; text-align: center;">
                            <p style="color: var(--text-muted); margin-bottom: 10px; font-size: 0.9rem;">
                                Stuck? You can request a hint from command, but it will cost you.
                            </p>
                            <form method="POST" style="margin: 0;">
                                <button type="submit" name="buy_hint" class="btn btn-outline" style="border-color: #f59e0b; color: #f59e0b; font-size: 0.85rem; padding: 8px 15px;">
                                    🔓 Unlock Hint (-<?php echo $hint_cost; ?> Points)
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
        </div>