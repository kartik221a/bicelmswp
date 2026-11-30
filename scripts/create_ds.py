#!/usr/bin/env python3
"""Create the BICE red/white/black design system in Stitch."""
import json, sys
sys.path.insert(0, '/home/z/my-project/scripts')
from stitch import call_tool

PROJECT = '7527882347727101012'
design_md = open('/home/z/my-project/scripts/DESIGN.md').read()

args = {
    'projectId': PROJECT,
    'designSystem': {
        'displayName': 'BICE LMS - Red/White/Black Premium',
        'theme': {
            'colorMode': 'LIGHT',
            'colorVariant': 'EXPRESSIVE',
            'customColor': '#C8102E',
            'overridePrimaryColor': '#C8102E',
            'overrideSecondaryColor': '#0A0A0A',
            'overrideTertiaryColor': '#8C0D20',
            'overrideNeutralColor': '#F5F5F5',
            'headlineFont': 'SORA',
            'bodyFont': 'INTER',
            'roundness': 'ROUND_EIGHT',
            'designMd': design_md,
        },
    },
}

out = call_tool('create_design_system', args)
print(json.dumps(out, indent=1)[:8000])
