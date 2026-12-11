"""Named sample presets. Values are examples for the write-up."""

PRESETS = {
    'No Recoil': 'Preset No Recoil on the COD Warzone page.',
    'Loot ESP': 'COD Warzone entry called Loot ESP.',
    'Buy Station Radar': 'COD Warzone entry called Buy Station Radar.',
}


def names():
    return list(PRESETS)


def get(name):
    return PRESETS[name]
# phr9-8966
