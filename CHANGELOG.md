# Changelog

## Unreleased

### Changed
- 將 `CartItem` 的動態屬性寫入移除，避免 PHP 8.2+ 的 deprecation。
- 修正登出時的購物車清理邏輯，現在會清除所有 `cart` / `cart.*` 的 session key。
- 將 `Cart::store()` / `Cart::restore()` 的資料格式由 `serialize()` / `unserialize()` 改為 JSON payload。
- 更新 `composer.json` 的測試堆疊宣告，對齊 Laravel 11/12 的 `testbench` 版本矩陣。
- 將套件最低 PHP 版本調整為 `^8.2`。

### Fixed
- `store()` / `restore()` 現在可正確保留 `taxRate` 與 `associatedModel` 的往返資料。
- 補強測試，驗證購物車儲存、還原、總計、稅額與 logout 清理行為。

### Notes
- `phpunit` 執行仍可見 1 個 deprecation，來源為 `orchestra/testbench-core`，不是此套件本體。
