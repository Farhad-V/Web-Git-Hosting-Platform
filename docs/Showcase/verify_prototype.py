"""Browser checks and reproducible screenshots for the offline UI prototype.

Run from repository root with: python docs/Showcase/verify_prototype.py
Requires Python Playwright and either Chromium or Playwright's installed browser.
No application API, authentication credentials, or live Git operation is used.
"""
from pathlib import Path
import os
from playwright.sync_api import sync_playwright

root = Path(__file__).resolve().parent
url = (root / "prototype/index.html").as_uri()
images = root / "images"
images.mkdir(exist_ok=True)

def capture(page, name, target=None):
    if target:
        page.goto(url + "#" + target)
    page.locator("main h1").first.wait_for(state="visible")
    page.evaluate("window.scrollTo(0, 0)")
    page.wait_for_timeout(100)
    assert page.evaluate("window.scrollY === 0"), f"{name}: screenshot must start at top"
    heading = page.locator("main h1").first.bounding_box()
    header = page.locator(".app-header").bounding_box()
    assert heading and header and heading["y"] >= header["y"] + header["height"], f"{name}: heading obscured by sticky header"
    page.screenshot(path=str(images / f"{name}.jpg"), type="jpeg", quality=85, full_page=True, animations="disabled")

with sync_playwright() as p:
    browser = p.chromium.launch(executable_path=os.environ.get("CHROMIUM_PATH") or None, args=["--no-sandbox", "--disable-dev-shm-usage"])
    page = browser.new_page(viewport={"width": 1280, "height": 760}, device_scale_factor=1, reduced_motion="reduce")
    errors, external = [], []
    page.on("pageerror", lambda error: errors.append(str(error)))
    page.on("request", lambda request: external.append(request.url) if request.url.startswith(("http://", "https://")) else None)
    page.goto(url)
    page.get_by_role("heading", name="Welcome, Farhad Valizadegan").wait_for(state="visible")
    capture(page, "dashboard")
    page.get_by_role("searchbox", name="Search repositories").fill("atlas")
    assert page.locator(".repo-card").count() == 1
    page.get_by_role("searchbox", name="Search repositories").fill("")
    page.get_by_role("link", name="farhad-valizadegan/atlas-api").click()
    page.get_by_text("# Atlas API", exact=False).wait_for(state="visible")
    capture(page, "code-browser")
    page.get_by_role("button", name="routes.ts").click()
    page.get_by_text("export const routes", exact=False).wait_for(state="visible")
    page.locator("#branch").select_option("feature/repository-browser")
    page.get_by_text("Sample branch preview", exact=False).wait_for(state="visible")
    page.get_by_role("link", name="Branches").click()
    page.get_by_role("searchbox", name="Search branches").fill("feature")
    assert page.locator("#branch-list .row").count() == 1
    page.get_by_role("searchbox", name="Search branches").fill("")
    page.get_by_role("link", name="Pull requests").click()
    page.get_by_role("button", name="View comparison").first.click()
    capture(page, "pull-request-review")
    page.get_by_role("button", name="Simulate changed refs").click()
    assert page.get_by_role("button", name="Confirm merge").is_disabled()
    page.get_by_role("button", name="Review refreshed comparison").click()
    page.get_by_role("button", name="Confirm merge").click()
    page.get_by_role("button", name="Merge sample").click()
    page.get_by_text("merged", exact=True).wait_for(state="visible")
    page.get_by_role("link", name="Actions").click()
    page.get_by_role("button", name="View run").first.click()
    capture(page, "actions-checks")
    page.get_by_role("button", name="All runs").click()
    page.get_by_role("button", name="Run checks", exact=True).click()
    page.get_by_role("button", name="Queue sample run").click()
    page.get_by_text("queued", exact=True).wait_for(state="visible")
    page.get_by_role("button", name="Cancel run").click()
    page.get_by_text("cancelled", exact=True).wait_for(state="visible")
    page.get_by_role("link", name="Commits").click()
    page.get_by_role("button", name="Next").click()
    page.get_by_text("Page 2 of 2").wait_for(state="visible")
    page.get_by_role("link", name="Access tokens").click()
    capture(page, "access-tokens")
    page.get_by_role("button", name="Create token").click()
    page.get_by_role("textbox", name="Token name").fill("sample only")
    page.get_by_role("button", name="Create sample token").click()
    page.get_by_text("DEMO-NOT-A-REAL-TOKEN", exact=True).wait_for(state="visible")
    page.get_by_role("button", name="Done").click()
    page.get_by_text("DEMO-NOT-A-REAL-TOKEN", exact=True).wait_for(state="detached")
    page.get_by_role("button", name="Revoke").first.click()
    page.get_by_role("dialog").get_by_role("button", name="Revoke", exact=True).click()
    page.get_by_text("sample only", exact=True).wait_for(state="visible")
    page.get_by_role("link", name="Repositories", exact=True).click()
    page.get_by_role("button", name="New repository").click()
    page.get_by_role("textbox", name="Repository name").fill("new-sample")
    page.get_by_role("button", name="Create", exact=True).click()
    page.get_by_role("link", name="farhad-valizadegan/new-sample").click()
    page.get_by_text("No commits yet", exact=True).wait_for(state="visible")
    page.get_by_role("button", name="Preview public visitor").click()
    page.get_by_role("heading", name="Repository unavailable").wait_for(state="visible")
    assert page.get_by_role("link", name="Settings").count() == 0
    page.get_by_role("link", name="Return to repositories").click()
    page.get_by_role("link", name="farhad-valizadegan/atlas-api").click()
    page.goto(url + "#design")
    capture(page, "design-system-light")
    page.locator("#theme").click()
    assert page.locator("html").get_attribute("data-theme") == "dark"
    capture(page, "design-system-dark")
    page.goto(url + "#code")
    capture(page, "code-dark")
    # Mobile layout on representative pages; horizontal scrolling is allowed only within tabs or code.
    page.set_viewport_size({"width":390,"height":844})
    for target in ["dashboard","code","pulls","actions","tokens","design"]:
        page.goto(url+"#"+target)
        page.wait_for_timeout(50)
        assert page.evaluate("document.documentElement.scrollWidth <= innerWidth"), target
    page.goto(url+"#code")
    capture(page,"code-mobile")
    assert not errors, errors
    assert not external, external
    browser.close()
print("PASS: dashboard search and creation, file/branch navigation, PR stale-ref review/merge, built-in Actions queue/cancel, commit pagination, token secret/revocation, private concealment, theme, mobile overflow, no external requests or JS errors.")
