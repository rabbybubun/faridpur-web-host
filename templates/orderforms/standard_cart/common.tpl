<link rel="stylesheet" type="text/css" href="{assetPath file='all.min.css'}?v={$versionHash}" />
{assetExists file="custom.css"}
<link rel="stylesheet" type="text/css" href="{$__assetPath__}?v={$versionHash}" />
{/assetExists}
<script type="text/javascript" src="{assetPath file='scripts.min.js'}?v={$versionHash}"></script><style>
@media (min-width: 992px) {
  .main-body-wrapper .container.main-content-container:has(#order-standard_cart) {
    max-width: 1340px !important;
    width: 94% !important;
  }
}
.main-content-container:has(#order-standard_cart) > .row > .primary-content {
  flex: 0 0 100% !important;
  max-width: 100% !important;
  width: 100% !important;
}
#order-standard_cart,
#order-standard_cart > .row,
#order-standard_cart .cart-body,
#order-standard_cart .domain-checker-container,
#order-standard_cart .domain-pricing,
#order-standard_cart .domain-pricing > .bg-white {
  width: 100% !important;
  max-width: 100% !important;
  float: none !important;
}
#order-standard_cart .tld-pricing-header,
#order-standard_cart .tld-row {
  width: 100% !important;
  max-width: 100% !important;
  display: flex !important;
  flex-wrap: wrap !important;
  align-items: center !important;
}
@media (min-width: 768px) {
  #order-standard_cart .tld-row > .col-md-4,
  #order-standard_cart .tld-pricing-header > .col-md-4 {
    flex: 0 0 30% !important;
    max-width: 30% !important;
  }
  #order-standard_cart .tld-row > .col-md-8,
  #order-standard_cart .tld-pricing-header > .col-md-8 {
    flex: 0 0 70% !important;
    max-width: 70% !important;
  }
  #frmDomainChecker .col-md-8.offset-md-2 {
    flex: 0 0 90% !important;
    max-width: 90% !important;
    margin-left: 5% !important;
  }
}
@media (min-width: 576px) {
  #frmDomainTransfer .col-sm-8.offset-sm-2 {
    flex: 0 0 100% !important;
    max-width: 100% !important;
    margin-left: 0 !important;
  }
}
</style>