<?php

// Auth Routes
define('AUTH_LOGIN', 'api.login');
define('AUTH_REGISTER', 'api.register');
define('AUTH_LOGOUT', 'api.logout');


// Molecule Routes
define('MOLECULE_CREATE', 'api.molecules.store');
define('MOLECULE_UPDATE', 'api.molecules.update');
define('MOLECULE_DELETE', 'api.molecules.destroy');
define('MOLECULE_SHOW', 'api.molecules.show');
define('MOLECULE_INDEX', 'api.molecules.index');

// Category Routes
define('CATEGORY_CREATE', 'api.categories.store');
define('CATEGORY_UPDATE', 'api.categories.update');
define('CATEGORY_DELETE', 'api.categories.destroy');
define('CATEGORY_SHOW', 'api.categories.show');
define('CATEGORY_INDEX', 'api.categories.index');

// Product Draft Routes
define('PRODUCT_DRAFT_CREATE', 'api.product-drafts.store');
define('PRODUCT_DRAFT_UPDATE', 'api.product-drafts.update');
define('PRODUCT_DRAFT_DELETE', 'api.product-drafts.destroy');
define('PRODUCT_DRAFT_SHOW', 'api.product-drafts.show');
define('PRODUCT_DRAFT_INDEX', 'api.product-drafts.index');

// Product Published Routes
define('PRODUCT_PUBLISHED_CREATE', 'api.product-published.store');
define('PRODUCT_PUBLISHED_UPDATE', 'api.product-published.update');
define('PRODUCT_PUBLISHED_DELETE', 'api.product-published.destroy');
define('PRODUCT_PUBLISHED_SHOW', 'api.product-published.show');
define('PRODUCT_PUBLISHED_INDEX', 'api.product-published.index');
