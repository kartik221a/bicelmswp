#!/usr/bin/env python3
"""Generate one Stitch screen. Usage: gen_screens.py <key>"""
import json, sys
sys.path.insert(0, '/home/z/my-project/scripts')
from stitch import call_tool

PROJECT = '7527882347727101012'
DS = 'assets/10213332226721938922'

BRAND = ("BICE — premium online learning platform (LMS). Follow the attached design system strictly: "
         "light mode, pure white surfaces, deep black #0A0A0A text and dark bands, single red accent "
         "#C8102E used sparingly, Sora for headings, Inter for body, 8px radius buttons, 16px radius cards. "
         "The look is bold editorial minimalism, expensive and confident. Use realistic sample content. ")

SCREENS = {
    'desktop_home': {
        'deviceType': 'DESKTOP',
        'prompt': BRAND + "Screen: public marketing landing page. Sticky white header: black BICE wordmark with a red dot accent, nav links Courses / Mentors / Pricing / About, black 'Log in' button, red 'Get started' button. White hero: huge black Sora headline 'Learn skills that move your career forward' with the word 'career' in red, gray subtext, red primary CTA 'Start learning free', secondary white button with black border 'Explore courses'; right side duotone red/black photo of a confident learner; stats row 50K+ learners, 200+ courses, 4.8 average rating with big bold black numbers. Black band section 'Featured courses' with a horizontal row of white course cards: image, red-tint category tag, bold title, instructor avatar and name, red rating stars, bold price. White 'Why BICE' section with three gray-100 feature cards with red icon accents. Mentor strip with circular avatars. Red-tint CTA banner with black text and red button. Full black footer with link columns, newsletter input, red hover links.",
    },
    'desktop_courses': {
        'deviceType': 'DESKTOP',
        'prompt': BRAND + "Screen: course catalog page 'All Courses'. Same white sticky header as the landing page. Left sidebar filters on white: search input, categories with checkboxes (Development, Design, Business, Data, Marketing), level pills (Beginner/Intermediate/Advanced), price range, rating. Top bar with result count 'Showing 24 of 200 courses' and sort dropdown. Grid of 9 white course cards with 16px radius: course image, red-tint category tag, bold black title, instructor avatar row, red star rating with count, duration and lesson count in gray, bold black price with some showing 'Bestseller' black pill badges and one red 'NEW' tag. Pagination at bottom: black square page numbers with red active page. Black footer.",
    },
    'desktop_student_dash': {
        'deviceType': 'DESKTOP',
        'prompt': BRAND + "Screen: logged-in student dashboard. Black left sidebar: BICE logo on top, nav items Dashboard (active, red left rail + red text), My Courses, Browse, Certificates, Wishlist, Messages, Settings; bottom user card with avatar. White main area: 'Welcome back, Aarav' big black headline with red period, three stat cards on gray-100: Courses in progress 4, Hours learned 128, Streak 12 days with red flame accent. 'Continue learning' section: two wide white cards with course thumbnail, bold title, red progress bar with '68%' label, black 'Resume' button. Right column: 'Upcoming live session' black card with white text and red time badge, 'Achievements' white card with red medals, weekly activity bar chart in red bars on gray-100 track. Recommended courses row of 3 cards. Top header bar: search input, notification bell with red dot, avatar.",
    },
    'desktop_learning': {
        'deviceType': 'DESKTOP',
        'prompt': BRAND + "Screen: course learning interface (lesson view). Minimal black top bar: back arrow, course title 'Advanced React Patterns', lesson title, red 'Complete & continue' button on the right. Left main area: large 16:9 video player with duotone red/black cover, play controls, timestamp 04:12 / 18:30, below it tabs Overview / Notes / Discussion / Resources with white content card: lesson description, instructor row, and a note-taking textarea with red 'Save note' button. Right sidebar on white: curriculum accordion 'Course content' 8 modules with lesson rows, current lesson highlighted with red tint background and red play icon, checkmarks in black for finished lessons, progress header 'Module 4 of 8' with red progress bar. Quiz teaser card at the bottom of the sidebar.",
    },
    'desktop_admin_dash': {
        'deviceType': 'DESKTOP',
        'prompt': BRAND + "Screen: admin dashboard for BICE LMS. Same black left sidebar as student dashboard but admin nav: Overview (active), Courses, Users, Enrollments, Payments, Reports, Settings. White main: 'Platform overview' headline with date-range picker. KPI row of four cards: Revenue ₹8,42,500 this month with red up-trend arrow, Active learners 12,480, New enrollments 1,206, Completion rate 74% — big bold black numbers on gray-100 cards. Large line chart of revenue trend with red line. Bar chart of top course categories in red bars. 'Recent enrollments' white table with black header band, white rows, gray-300 dividers: learner avatar+name, course, date, amount, black status pill for Paid and red-tint pill for Refunded. Top bar with admin avatar and search.",
    },
    'desktop_auth': {
        'deviceType': 'DESKTOP',
        'prompt': BRAND + "Screen: authentication — sign in. Split layout: left half pure black panel with huge white Sora headline 'Welcome back to BICE', small red dot logo, three short white value bullets with red check icons, duotone red/black abstract graphic. Right half white panel: 'Sign in' black heading, gray subtext, email and password inputs with gray-100 fill and 8px radius, red 'Sign in' primary button full width, 'Continue with Google' white button with black border, divider 'or', links 'Forgot password?' in red, footer line 'New to BICE? Create account' with red link. Small trust row: '10,000+ learners joined this month'.",
    },
    'desktop_checkout': {
        'deviceType': 'DESKTOP',
        'prompt': BRAND + "Screen: course checkout and payment page (Cashfree gateway). White top bar with BICE logo and secure lock badge. Two columns: left 'Order summary' card with course image, title 'Advanced React Patterns', instructor, bullet list of included items with red check icons, coupon code input with black 'Apply' button showing '-20% BICE20' applied in red. Right column white card 'Payment details': order total ₹4,799 with GST breakdown, payment method tabs UPI / Card / Netbanking / Wallet as pills with UPI active in red, UPI ID input with gray-100 fill, red 'Pay ₹4,799' primary button with lock icon, below it small gray trust text 'Secured by Cashfree · 256-bit encryption' and refund policy link. Black footer strip with support contact.",
    },
    'mobile_home': {
        'deviceType': 'MOBILE',
        'prompt': BRAND + "Screen: mobile version of the public landing page (390px wide). Compact white header: BICE logo, red dot, hamburger menu. Hero on white: big black Sora headline, red keyword, gray subtext, full-width red 'Start learning free' button, ghost 'Explore courses' link; duotone red/black hero image below. Stats row in a gray-100 card. Featured courses: horizontally scrollable white cards. Why BICE stacked feature cards. Red-tint CTA banner. Black footer collapsed into stacked links and social icons.",
    },
    'mobile_student_dash': {
        'deviceType': 'MOBILE',
        'prompt': BRAND + "Screen: mobile student dashboard (390px wide). Black top bar with BICE logo and avatar. White body: greeting 'Welcome back, Aarav' with red period, horizontal stat chips row (4 courses, 128 hrs, 12-day streak with red flame). 'Continue learning' stacked white cards with thumbnail, red progress bar, percent label, black Resume button. Upcoming live session black card with red badge. Bottom navigation bar in white with 5 icons: Home (active red), Courses, Browse, Certificates, Profile.",
    },
    'tablet_student_dash': {
        'deviceType': 'TABLET',
        'prompt': BRAND + "Screen: tablet student dashboard (834px wide landscape). Condensed black sidebar with icons only and tooltips, BICE red dot logo on top. White main area: greeting headline, three stat cards on gray-100 in a row, 'Continue learning' grid of two wide cards with red progress bars, right column 'Upcoming live session' black card and 'Achievements' white card with red medals. Bottom of main: recommended courses row of two cards. Header with search and avatar.",
    },
}

def main():
    key = sys.argv[1]
    spec = SCREENS[key]
    out = call_tool('generate_screen_from_text', {
        'projectId': PROJECT,
        'prompt': spec['prompt'],
        'deviceType': spec['deviceType'],
        'designSystem': DS,
    }, timeout=1500)
    with open(f'/tmp/stitch_gen_{key}.json', 'w') as f:
        json.dump(out, f, indent=1)
    print('done', key)

if __name__ == '__main__':
    main()
