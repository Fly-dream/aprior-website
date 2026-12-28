# T163 · Public account links and Android volunteers

## Plan

Publish the privacy and deletion information, then collect explicit Google Play test requests outside the document root.

## Done

The live Spaceship site serves /privacy/, /delete-account/ and /testing/. Deployment requires PHP and a writable private sibling directory named aprior-test-requests, outside the document root. GitHub Pages alone cannot process submissions. Keep the TSV and CSV private. Run python3 scripts/export-testers.py with requests and hosting access for a local review copy. Review addresses before import. An application does not prove email ownership or Play enrollment. Remove withdrawn requests and delete both copies after testing. Monitor hi@aprior.ai for requests.
