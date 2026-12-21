paths=['','vest-nam/','tuytsi-wool/','mac-dep/','mac-dep/suit-bespoke-la-gi-giai-ma-suc-hut-cua-bieu-tuong-thoi-trang-nam-cao-cap/','dat-lich/','he-thong-cua-hang/','san-pham-may-do/','vai-phu-kien-vai/','?s=132505','wp-admin/']
from pathlib import Path
laragon = Path(__file__).resolve().parents[1]/'.dunnio-local'/'laragon-client.ini'
url='http://vestonduynguyen-redesign-web-local.test/' if laragon.exists() else 'http://127.0.0.1:8090/'
from playwright.sync_api import sync_playwright,expect

import re
def check_button(button, background, foreground):
    expect(button).to_have_css('background-color', background)
    expect(button).to_have_css('color', foreground)
    expect(button.locator('svg use[href="#up-right"]')).to_have_count(0)


burgundy = 'rgb(108, 18, 18)'
white = 'rgb(255, 255, 255)'
with sync_playwright() as pw:
 b=pw.chromium.launch(channel="chrome",headless=True)
 for w in (1440,390):
    p=b.new_page(viewport={'width':w,'height':850},is_mobile=w<500,has_touch=w<500,locale='vi-VN',reduced_motion='reduce')
    p.set_default_timeout(11000)
    p.set_default_navigation_timeout(30000)
    errors=[]
    p.on('pageerror',lambda err:errors.append(str(err)))
    p.on('response',lambda r:errors.append((r.status,r.url)) if r.status>=400 else None)
    loc=p.locator
    click=p.click
    def go(i):
        p.goto(url+paths[i])
        assert p.evaluate('document.documentElement.scrollWidth<=innerWidth')
    go(0)
    if w==390:
        click('.hamb')
        expect(loc('#directory')).to_be_visible()
        p.keyboard.press('Escape')
    expect(loc('.scroll-link,.campaign-controls,.campaign-bar,.slide-picker,.segments,#slide-number')).to_have_count(0)
    expect(loc('.campaign-pause')).to_have_attribute('data-paused', 'true')
    check_button(loc('.campaign-link'), white, burgundy)
    check_button(loc('#showrooms .section-heading .button'), burgundy, white)
    check_button(loc('.showroom-actions a').first, burgundy, white)
    check_button(loc('.showroom-actions a').nth(1), burgundy, white)
    expect(loc('.showroom-actions a').nth(1)).to_have_text('Chỉ đường (mở tab mới)')
    check_button(loc('.site-footer .appointment-band .button'), white, burgundy)
    check_button(loc('.footer-showrooms .button'), white, burgundy)
    expect(loc('.site-footer')).to_have_css('background-color', burgundy)
    expect(loc('.site-footer iframe, .site-footer form')).to_have_count(0)
    expect(loc('.footer-bottom a[href*="chinh-sach-quyen-rieng-tu"]')).to_be_visible()
    click('[data-step="1"]')
    assert 'measure.webp' in loc('#process-image').get_attribute('src')
    click('[data-filter="business"]')
    expect(loc('.collection-card:visible')).to_have_count(1)
    click('[data-filter="all"]')
    click('[data-fabric="linen"]')
    loc('#fabric-image').evaluate('(i)=>i.decode()')
    loc('.review-pages button').nth(1).click()
    expect(loc('.review-pages button').nth(1)).to_have_attribute('aria-pressed','true')
    loc('.review-photo').nth(1).click()
    loc('#gallery-dialog img').evaluate('(i)=>i.decode()')
    p.keyboard.press('Escape')
    click('.utilities [data-open="finder"]')
    loc('#finder input').fill('132505')
    loc('#finder input').press('Enter')
    expect(loc('.piece')).to_have_count(1)
    print('home + SKU search',w,flush=True)
    go(1)
    click('[data-open="filters"]')
    loc('[name=color][value="Nâu"]').check()
    click('#filter-form [type=submit]')
    expect(loc('.piece:visible')).to_have_count(1)
    loc('#order').select_option('za')
    p.reload()
    expect(loc('.piece:visible')).to_have_count(1)
    click('.piece:visible [data-save]')
    click('.piece:visible a')
    expect(loc('.product-actions .save')).to_have_attribute('aria-pressed','true')
    click('.enlarge')
    expect(loc('#zoom')).to_be_visible()
    p.keyboard.press('Escape')
    go(2)
    loc('.piece .save').first.click()
    click('.saved-link')
    expect(loc('#saved .piece')).to_have_count(2)
    click('#book-saved')
    expect(loc('[name=selection]')).to_have_value(re.compile('.*132505.*BNO1M14.*'))
    print('catalog, filters, detail, saved, booking',w,flush=True)
    expect(loc('.site-footer .appointment-band')).to_have_count(0)
    check_button(loc('.visit-form .button'), burgundy, white)
    assert not loc('.visit-form').evaluate('(form)=>form.checkValidity()')
    go(6)
    click('[data-city=hcm]')
    expect(loc('[data-region]:visible')).to_have_count(1)
    click('[data-region]:visible a[href*="studio="]')
    expect(loc('select[name=studio] option:checked')).to_contain_text('Hồ Văn Huê')
    go(3)
    click('.lead-story')
    expect(loc('.reader h2')).to_have_count(4)
    loc('.reader nav a').nth(1).click()
    assert p.url.endswith('#phan-2'),p.url
    assert not errors,errors
    print('showroom + journal links + no browser errors',w,flush=True)
    p.close()

 p = b.new_page(viewport={'width': 1440, 'height': 850})
 p.clock.install()
 p.goto(url)
 slides = p.locator('.campaign-photos > *')
 expect(slides.nth(0)).to_have_class('is-current')
 p.locator('.campaign-pause').wait_for()
 # Wait for IntersectionObserver to report that the campaign is in view.
 p.evaluate('new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve)))')
 p.clock.run_for(6600)
 expect(slides.nth(1)).to_have_class('is-current')
 expect(p.locator('.campaign-link')).to_have_attribute('href', re.compile('/vest-cuoi/$'))
 p.locator('.campaign-pause').click()
 p.clock.run_for(6600)
 expect(slides.nth(1)).to_have_class('is-current')
 p.locator('.campaign-pause').click()
 p.clock.run_for(6600)
 expect(slides.nth(2)).to_have_class('is-current')
 p.locator('.campaign-link').focus()
 p.clock.run_for(6600)
 expect(slides.nth(2)).to_have_class('is-current')
 p.close()
 print('Campaign timer, pause, resume and focus', flush=True)

 b.close()

