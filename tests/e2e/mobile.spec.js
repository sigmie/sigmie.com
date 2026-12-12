import { test, expect } from '@playwright/test';

test.describe('Mobile responsive', () => {
    test('homepage menu jumps to the search playground and closes', async ({ page }) => {
        await page.goto('/');
        await page.getByRole('button', { name: 'Open menu' }).click();
        const menu = page.getByRole('navigation', { name: 'Mobile' });
        await menu.getByRole('link', { name: 'Playground' }).click();
        await expect(menu).toBeHidden();
        await expect(page).toHaveURL(/#playground$/);
        await expect(page.getByRole('textbox', { name: 'Search movie and TV show plots' })).toBeInViewport();
    });

    test('docs hamburger opens mobile sidebar', async ({ page }) => {
        await page.goto('/docs/v2/introduction');
        const trigger = page.getByRole('button', { name: 'Open menu' });
        await expect(trigger).toBeVisible();
        await trigger.click();
        // The menu lists the docs pages on phones
        await expect(page.getByRole('navigation', { name: 'Mobile' }).getByRole('link', { name: 'Installation' })).toBeVisible();
    });

});
