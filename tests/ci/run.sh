#!/usr/bin/env bash
# Compatibility checks for this plugin. The organisation's shared workflow (hginnerup-wordpress/.github,
# wordpress-compat.yml) runs it on a fresh WordPress with the plugin active:
#   run.sh bare    the plugin alone, without Oxygen or ACF
#   run.sh stack   with $STACK, e.g. oxygen4+acf-pro or oxygen6+scf: fixtures and page checks
# It uses `wp` (WP-CLI for the test site), `wpci` (page checks, see the shared workflow) and the
# variables WP_DIR, STACK, FIXTURES_DIR and WPCI_TMP. The admin is logged in (wpci login).
set -euo pipefail
pages="$WPCI_TMP"
status=0
check() { "$@" || status=1; }

case "${1:-}" in
  bare)
    # Without a builder the plugin loads nothing and says so.
    check wpci html "$pages/plugins.html" 'needs Oxygen 6 or Oxygen 4 to be active'
    ;;

  stack)
    if [ "$STACK" = none ]; then
      echo "Stack none: the checks above (bare) are all."; exit 0
    fi
    check wpci get /wp-admin/plugins.php "$pages/plugins.html" --admin
    check wpci no-html "$pages/plugins.html" 'needs Oxygen 6 or Oxygen 4 to be active'
    mkdir -p "$WP_DIR/wp-content/mu-plugins"
    cp "$FIXTURES_DIR/mu-plugins/dyneo-test-fields.php" "$WP_DIR/wp-content/mu-plugins/"

    case "$STACK" in
      oxygen4*)
        wp eval-file "$FIXTURES_DIR/oxygen4.php"
        echo "Field lists (nested Flexible Content)"
        check wp eval-file "$FIXTURES_DIR/oxygen4-field-list.php"

        echo "Flat sections, a layout without a part"
        check wpci get /dyneo-flexible-test/ "$pages/flat-admin.html" --admin
        check wpci order "$pages/flat-admin.html" \
          'First intro title' 'Body of the first intro.' 'Quote number one.' 'Author One' \
          'Second intro title' 'Body of the second intro.' 'no Reusable Part named' 'Quote number two.' 'Author Two'
        check wpci html "$pages/flat-admin.html" '/first/' 'CTA link'
        check wpci get /dyneo-flexible-test/ "$pages/flat.html"
        check wpci order "$pages/flat.html" 'First intro title' 'Quote number one.' 'Second intro title' 'Quote number two.'
        # The admin hint is for editors only.
        check wpci absent "$pages/flat.html" 'no Reusable Part named'

        echo "Nested Flexible Content, disabled layouts"
        check wpci get /dyneo-nested-flexible-test/ "$pages/nested.html"
        check wpci order "$pages/nested.html" \
          'Nested page intro' 'Outer one heading' 'Card 1.0' 'Card 1.2' 'Outer one closing' \
          'Outer three heading' 'Note 3.0' 'Card 3.1' 'Outer three closing'
        check wpci absent "$pages/nested.html" 'Disabled intro' 'Disabled note 1.1' 'no Reusable Part named'
        ;;

      oxygen6*)
        # Oxygen 6 component fixtures are not built yet: only loading and a front page are checked.
        echo "::notice::Oxygen 6: the plugin loads and pages render. Component rendering of Flexible Content is not covered yet."
        check wpci get / "$pages/front.html"
        ;;

      *)
        echo "::error::No checks for stack $STACK"; status=1 ;;
    esac
    ;;

  *)
    echo "usage: run.sh bare|stack" >&2; exit 2 ;;
esac
exit "$status"
