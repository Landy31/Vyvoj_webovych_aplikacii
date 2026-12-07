<?php
/** @var \App\Models\Product[] $products */
/** @var \App\Models\Category[] $categories */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$isAdmin = $user->isLoggedIn() && $user->getRole() === 'admin';
$columnCount = $isAdmin ? 7 : 6;
?>
<div class="crud-page">
    <div class="crud-heading">
        <div>
            <p class="eyebrow">SPRÁVA OBCHODU</p>
            <h1>Produkty</h1>
            <p class="page-description">Zoznam produktov uložených v databáze E-Clothing.</p>
        </div>
        <?php if ($isAdmin) : ?>
            <a class="button button-primary" href="<?= $link->url('product.add') ?>">＋ Pridať produkt</a>
        <?php else : ?>
            <span class="role-note">Režim iba na čítanie</span>
        <?php endif; ?>
    </div>

    <section class="crud-card" aria-labelledby="product-list-title" data-product-catalog>
        <div class="crud-card-heading">
            <div>
                <h2 id="product-list-title">Zoznam produktov</h2>
                <p><?= count($products) ?> záznamov v databáze</p>
            </div>
        </div>

        <?php if ($products === []) : ?>
            <div class="empty-table-state">
                <div class="empty-table-icon">◇</div>
                <h3>Zatiaľ tu nie sú žiadne produkty</h3>
                <p><?= $isAdmin ? 'Pridajte prvý produkt a zobrazí sa v tomto zozname.' : 'Zatiaľ nie sú dostupné žiadne produkty.' ?></p>
                <?php if ($isAdmin) : ?>
                    <a class="button button-primary" href="<?= $link->url('product.add') ?>">Pridať prvý produkt</a>
                <?php endif; ?>
            </div>
        <?php else : ?>
            <form class="product-filter-panel" data-product-filters role="search" aria-label="Filtrovanie a triedenie produktov">
                <div class="filter-field filter-search-field">
                    <label for="product-search">Vyhľadať produkt</label>
                    <input id="product-search" type="search" placeholder="Názov, popis, farba, veľkosť..." data-filter-search>
                </div>
                <div class="filter-field">
                    <label for="product-category-filter">Kategória</label>
                    <select id="product-category-filter" data-filter-category>
                        <option value="">Všetky kategórie</option>
                        <?php foreach ($categories as $category) : ?>
                            <option value="<?= (int)$category->getId() ?>"><?= $escape($category->getName()) ?></option>
                        <?php endforeach; ?>
                        <option value="none">Bez kategórie</option>
                    </select>
                </div>
                <div class="filter-field">
                    <label for="product-min-price">Cena od (€)</label>
                    <input id="product-min-price" type="number" min="0" step="0.01" placeholder="Min." data-filter-min-price>
                </div>
                <div class="filter-field">
                    <label for="product-max-price">Cena do (€)</label>
                    <input id="product-max-price" type="number" min="0" step="0.01" placeholder="Max." data-filter-max-price>
                </div>
                <div class="filter-field">
                    <label for="product-stock-filter">Dostupnosť</label>
                    <select id="product-stock-filter" data-filter-stock>
                        <option value="all">Všetky produkty</option>
                        <option value="available">Na sklade</option>
                        <option value="low">Nízky stav (1–5 ks)</option>
                        <option value="empty">Vypredané</option>
                    </select>
                </div>
                <div class="filter-field">
                    <label for="product-sort">Zoradiť podľa</label>
                    <select id="product-sort" data-filter-sort>
                        <option value="default">Pôvodné poradie</option>
                        <option value="name-asc">Názov A–Z</option>
                        <option value="name-desc">Názov Z–A</option>
                        <option value="price-asc">Cena od najnižšej</option>
                        <option value="price-desc">Cena od najvyššej</option>
                        <option value="stock-asc">Sklad: najmenej prvé</option>
                        <option value="stock-desc">Sklad: najviac prvé</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <p class="filter-result-count" data-filter-count aria-live="polite"><?= count($products) ?> produktov</p>
                    <button class="button button-secondary button-small" type="reset" data-filter-reset>Vymazať filtre</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="product-table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Produkt</th>
                        <th>Kategória</th>
                        <th>Cena</th>
                        <th>Veľkosť / farba</th>
                        <th>Sklad</th>
                        <?php if ($isAdmin) : ?><th>Akcie</th><?php endif; ?>
                    </tr>
                    </thead>
                    <tbody data-product-rows>
                    <?php foreach ($products as $product) : ?>
                        <?php $category = $product->getOneRelated(\App\Models\Category::class); ?>
                        <tr data-product-row
                            data-original-order="<?= (int)$product->getId() ?>"
                            data-name="<?= $escape($product->getName()) ?>"
                            data-description="<?= $escape($product->getDescription()) ?>"
                            data-category-id="<?= $category !== null ? (int)$category->getId() : '' ?>"
                            data-category-name="<?= $escape($category?->getName() ?? '') ?>"
                            data-price="<?= $escape($product->getPrice()) ?>"
                            data-stock="<?= (int)$product->getStockQuantity() ?>"
                            data-size="<?= $escape($product->getSize()) ?>"
                            data-color="<?= $escape($product->getColor()) ?>">
                            <td data-label="ID"><span class="id-chip">#<?= $product->getId() ?></span></td>
                            <td data-label="Produkt">
                                <strong><?= $escape($product->getName()) ?></strong>
                                <small class="table-description"><?= $escape($product->getDescription()) ?></small>
                            </td>
                            <td data-label="Kategória">
                                <?php if ($category !== null) : ?>
                                    <?php if ($isAdmin) : ?>
                                        <a class="category-text-link" href="<?= $link->url('category.edit', ['id' => $category->getId()]) ?>"><?= $escape($category->getName()) ?></a>
                                    <?php else : ?>
                                        <?= $escape($category->getName()) ?>
                                    <?php endif; ?>
                                <?php else : ?>
                                    <span class="muted-text">Bez kategórie</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="Cena"><strong><?= number_format((float)$product->getPrice(), 2, ',', ' ') ?> €</strong></td>
                            <td data-label="Veľkosť / farba"><?= $escape($product->getSize()) ?> · <?= $escape($product->getColor()) ?></td>
                            <td data-label="Sklad"><span class="stock-badge"><?= (int)$product->getStockQuantity() ?> ks</span></td>
                            <?php if ($isAdmin) : ?>
                                <td data-label="Akcie">
                                    <div class="row-actions">
                                        <a class="button button-small button-secondary" href="<?= $link->url('product.edit', ['id' => $product->getId()]) ?>">Upraviť</a>
                                        <form method="post" action="<?= $link->url('product.delete') ?>" class="inline-form">
                                            <input type="hidden" name="id" value="<?= $product->getId() ?>">
                                            <button class="button button-small button-danger" type="submit">Zmazať</button>
                                        </form>
                                    </div>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                    <tr data-filter-empty hidden>
                        <td colspan="<?= $columnCount ?>" class="filter-empty-cell">Zadaným filtrom nezodpovedá žiadny produkt.</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
