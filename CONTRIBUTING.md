# Development

Keep real CSV files, credentials and identifying error logs out of the repository. Use synthetic data for tests and issues. The packaged demo uses PHP 8.2 through 8.x. On Linux, with Composer 2, Git, unzip and Python 3 available, run

```sh
composer validate --strict
composer test
python3 -I scripts/package.py
bash scripts/consumer.sh
```

The consumer test uses an isolated temporary Git repository, a local tag and a Composer project with the public catalog disabled. No remote tag is pushed.

## Releasing 0.1.0

- Pushes to main and pull requests run the tests. Run the release.yml workflow with check for a manual rehearsal.
- Review the public repository, the exact commit, the package name and the ZIP checksum. Restrict the packagist environment to main. Set the repository variable PACKAGIST_RELEASE_SHA to the approved commit for one manual release. Run on main with mode release and confirmation `dasta-gmbh/support-export-masker 0.1.0`.
- Remove the variable when the workflow ends, including failure or cancellation. If a tag or upload may already exist, inspect the existing release before further action. Never move a published tag.
- Check the GitHub release downloads and both guides. Submit the repository URL once to Packagist. Only public code and synthetic examples belong in the repository. Branch versions may appear in the catalog.
- Once indexed, run verify on main while it still points at the tag. Leave confirmation empty. This mode checks the Composer lock and installed example against the released source. It never writes to GitHub or Packagist.
- For another release, review the new version, expected hashes, tests and documentation together. A Packagist hook may speed up refreshes. Do not store a Packagist account token in this workflow.
