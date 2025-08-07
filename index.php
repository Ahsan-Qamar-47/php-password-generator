<?php
include("generate.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Generator</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="icon-container">
                <svg class="shield-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-2.01L12 1z"></path>
                </svg>
            </div>
            <h1 class="title">Password Generator</h1>
            <p class="subtitle">Create secure passwords with custom options</p>
        </div>

        <form method="POST" class="card">
            <div class="card-header">
                <h3 class="card-title">Generate Password</h3>
                <p class="card-description">Customize your password settings below</p>
            </div>
            <div class="card-content">
                <!-- Error Message -->
                <?php if (!empty($errorMessage)): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($errorMessage); ?>
                    </div>
                <?php endif; ?>

                <!-- Password Display -->
                <div class="form-group">
                    <label class="label">Generated Password</label>
                    <div class="password-display">
                        <div class="password-field <?php echo !empty($generatedPassword) ? 'success' : 'empty'; ?>">
                            <?php echo !empty($generatedPassword) ? $generatedPassword : 'Click generate to create a password'; ?>
                        </div>
                        <?php if (!empty($generatedPassword)): ?>
                            <button type="button" class="copy-button" onclick="copyToClipboard()">
                                Copy
                            </button>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Password Strength -->
                    <?php if (!empty($generatedPassword)): ?>
                        <div class="strength-indicator">
                            <div class="strength-header">
                                <span class="strength-label">Password Strength</span>
                                <span class="strength-value <?php echo $strengthInfo['class']; ?>">
                                    <?php echo $strengthInfo['strength']; ?>
                                </span>
                            </div>
                            <div class="strength-bar">
                                <div class="strength-fill <?php echo $strengthInfo['class']; ?>" style="width: <?php echo $strengthInfo['width']; ?>"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Password Length -->
                <div class="slider-group">
                    <div class="slider-header">
                        <label class="label">Password Length</label>
                        <span class="length-value"><?php echo htmlspecialchars($currentLength); ?></span>
                    </div>
                    <input type="range" name="passwordLength" class="slider" min="5" max="50" value="<?php echo htmlspecialchars($currentLength); ?>" oninput="updateLengthDisplay(this.value)">
                    <div class="slider-labels">
                        <span>5</span>
                        <span>50</span>
                    </div>
                </div>

                <!-- Character Options -->
                <div class="checkbox-group">
                    <label class="label">Character Types</label>
                    <div class="checkbox-options">
                        <div class="checkbox-item">
                            <input type="checkbox" name="useUppercase" id="uppercase" class="checkbox" value="1" <?php echo isset($_POST["useUppercase"]) ? 'checked' : 'checked'; ?>>
                            <label for="uppercase" class="checkbox-label">Uppercase Letters (A-Z)</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="useLowercase" id="lowercase" class="checkbox" value="1" <?php echo isset($_POST["useLowercase"]) ? 'checked' : 'checked'; ?>>
                            <label for="lowercase" class="checkbox-label">Lowercase Letters (a-z)</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="useNumbers" id="numbers" class="checkbox" value="1" <?php echo isset($_POST["useNumbers"]) ? 'checked' : 'checked'; ?>>
                            <label for="numbers" class="checkbox-label">Numbers (0-9)</label>
                        </div>
                        <div class="checkbox-item">
                            <input type="checkbox" name="useSymbols" id="symbols" class="checkbox" value="1" <?php echo isset($_POST["useSymbols"]) ? 'checked' : ''; ?>>
                            <label for="symbols" class="checkbox-label">Symbols (!@#$%^&*)</label>
                        </div>
                    </div>
                </div>

                <!-- Generate Button -->
                <button type="submit" class="generate-button">
                    <svg class="icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 1l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-2.01L12 1z"></path>
                    </svg>
                    Generate Password
                </button>
            </div>
        </form>

        <!-- Footer -->
        <div class="footer">
            <p class="footer-text">Generated passwords are created on the server and not stored</p>
        </div>
    </div>

    <script>
        function updateLengthDisplay(value) {
            document.querySelector('.length-value').textContent = value;
        }

        function copyToClipboard() {
            const passwordField = document.querySelector('.password-field');
            const text = passwordField.textContent.trim();
            
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(() => {
                    const button = document.querySelector('.copy-button');
                    const originalText = button.textContent;
                    button.textContent = 'Copied!';
                    button.style.backgroundColor = '#16a34a';
                    setTimeout(() => {
                        button.textContent = originalText;
                        button.style.backgroundColor = '';
                    }, 2000);
                });
            } else {
                // Fallback for older browsers
                const textArea = document.createElement('textarea');
                textArea.value = text;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                alert('Password copied to clipboard!');
            }
        }
    </script>
</body>
</html>
