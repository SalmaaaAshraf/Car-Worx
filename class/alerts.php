<?php
namespace app;
class alerts {
    public static function printmessege($text, $type) {
        // Use CSS variables from your design system
        $styles = "
            :root {
                --dark: #0a0a0a;
                --darker: #070707;
                --accent: #d4af37;
                --accent-light: rgba(212, 175, 55, 0.15);
                --light: #f3f4f6;
                --gray: #9e9e9e;
                --success: #28a745;
                --warning: #ffc107;
                --danger: #dc3545;
            }
            
            .custom-alert {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 10000;
                width: 100%;
                text-align: center;
                margin: 0;
                padding: 1rem 0;
                font-weight: 600;
                box-sizing: border-box;
                font-family: 'Raleway', sans-serif;
                letter-spacing: 0.5px;
                backdrop-filter: blur(10px);
                -webkit-backdrop-filter: blur(10px);
                box-shadow: 0 4px 30px rgba(0, 0, 0, 0.3);
                border-bottom: 1px solid;
                animation: alertSlideIn 0.4s ease-out;
            }
            
            .alert-icon {
                padding: 0.3rem 0.6rem;
                border-radius: 50%;
                margin-right: 0.8rem;
                font-weight: bold;
                font-size: 0.9rem;
                display: inline-flex;
                align-items: center;
                justify-content: center;
            }
            
            @keyframes alertSlideIn {
                from { transform: translateY(-100%); }
                to { transform: translateY(0); }
            }
        ";
        
        if ($type == "danger") {
            echo "
            <style>{$styles}</style>
            <div class='custom-alert' style='
                background: rgba(10, 10, 10, 0.9);
                color: #d4af37;
                border-color:rgba(10, 10, 10, 0.9);
            '>
                <span class='alert-icon' style='
                    background-color: var(--danger);
                    color: white;
                '>!</span>
                {$text}
            </div>";
        } else {
            echo "
            <style>{$styles}</style>
            <div class='custom-alert' style='
                background: rgba(245, 245, 245, 0.95);
                color: var(--dark);
                border-color: rgba(212, 175, 55, 0.3);
            '>
                <span class='alert-icon' style='
                    background-color: var(--accent);
                    color: var(--dark);
                '>✓</span>
                {$text}
            </div>";
        }
    }
}









?>
































