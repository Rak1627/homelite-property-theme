# CTA Button Styling Reference
## For Claude Code Memory - Reusable Component

### HTML Structure
```html
<div class="cta-button-container">
    <a href="<?php echo home_url('/contact-us'); ?>" class="cta-button cta-dark">
        BUTTON TEXT HERE
    </a>
    <a href="<?php echo home_url('/contact-us'); ?>" class="cta-button cta-light">
        BUTTON TEXT HERE
    </a>
</div>
```

### CSS Classes Required
```css
/* CTA Button Container */
.cta-button-container {
    position: relative;
    display: inline-block;
    width: 208px;
    height: 48px;
}

/* Base CTA Button Styles */
.cta-button {
    font-size: 14px;
    font-weight: 600;
    padding: 12px 30px;
    border-radius: 4px;
    cursor: pointer;
    letter-spacing: 0px;
    text-transform: uppercase;
    position: absolute;
    top: 0;
    left: 0;
    overflow: hidden;
    transition: ease-in-out 0.4s;
    text-decoration: none;
    width: 208px;
    height: 48px;
    text-align: center;
    line-height: 24px;
    box-sizing: border-box;
}

/* Dark Button (Default Visible) */
.cta-dark {
    background-color: #24194A;
    color: #fff !important;
    border: 2px solid #24194A;
    display: block;
}

/* Light Button (Hidden by Default) */
.cta-light {
    background-color: #fff;
    color: #24194A !important;
    border: 2px solid #24194A;
    display: none;
}

/* Decorative icons for Dark Button */
.cta-dark::before,
.cta-dark::after {
    content: "";
    width: 12px;
    height: 12px;
    background-image: url('./images/Vector (1).png');
    background-size: contain;
    background-repeat: no-repeat;
    position: absolute;
    transition: all 0.3s ease;
}

.cta-dark::before {
    top: 8px;
    left: 8px;
}

.cta-dark::after {
    bottom: 8px;
    right: 8px;
}

/* Decorative icons for Light Button */
.cta-light::before,
.cta-light::after {
    content: "";
    width: 12px;
    height: 12px;
    background-image: url('./images/Vector (2).png');
    background-size: contain;
    background-repeat: no-repeat;
    position: absolute;
    transition: all 0.3s ease;
}

.cta-light::before {
    bottom: 8px;
    left: 8px;
}

.cta-light::after {
    top: 8px;
    right: 8px;
}

/* Hover Effect - Switch Buttons */
.cta-button-container:hover .cta-dark {
    display: none;
}

.cta-button-container:hover .cta-light {
    display: block;
}
```

### Key Features
- **Dual Button System**: Dark and light versions overlapped
- **Hover Switch Effect**: Buttons toggle on hover
- **Vector Icons**: Different icons for each state
- **Responsive**: Fixed dimensions 208px x 48px
- **Smooth Transitions**: 0.4s ease-in-out
- **Color Scheme**: #24194A (navy) and #fff (white)

### Vector Images Used
- **Dark Button**: `Vector (1).png` 
- **Light Button**: `Vector (2).png`

### Usage Notes
1. Change button text by replacing "BUTTON TEXT HERE"
2. Change link URL by modifying href attribute
3. Icons positioned in corners with diagonal animation
4. Works with WordPress theme directory structure

### Implementation Locations
- Header: Successfully implemented
- Contact forms, footers, etc: Use this reference

---
*File created for Claude Code memory and reusability*